"""Build database/data/lodgings.csv.gz from an OpenStreetMap extract of Indonesia.

Usage: python scripts/osm_lodgings.py indonesia-latest.osm.pbf database/data/lodgings.csv.gz
Needs pyosmium 4 (pip install osmium). Reads the file twice with C++ tag and
id filters, and keeps only the node locations it needs, so memory stays small.

Place assignment, first match wins:
1. nearest city or town within MAX_KM,
2. the addr:city tag,
3. nearest village, suburb or island within MAX_KM,
4. nearest city or town at any distance, so no lodging is dropped.
"""
import csv
import gzip
import math
import sys

import osmium

LODGING = {"hotel", "motel", "guest_house", "hostel", "apartment", "chalet"}
PLACES = {"city", "town"}
MINOR = {"village", "suburb", "island", "islet"}
MAX_KM = 25
CELL = 0.5  # degrees per grid cell for the nearest-place lookup


def kind_of(tags):
    if tags.get("leisure") == "resort":
        return "resort"
    tourism = tags.get("tourism")
    return tourism if tourism in LODGING else None


def address(tags):
    street = " ".join(filter(None, [tags.get("addr:street"), tags.get("addr:housenumber")]))
    return ", ".join(filter(None, [street, tags.get("addr:city") or tags.get("addr:subdistrict")]))


def stars(tags):
    value = (tags.get("stars") or "").strip()[:1]
    return value if value in "12345" and value else ""


def details(obj):
    tags = obj.tags
    return {
        "name": (tags.get("name") or "").strip(),
        "kind": kind_of(tags),
        "address": address(tags),
        "phone": (tags.get("phone") or tags.get("contact:phone") or "").split(";")[0].strip(),
        "website": (tags.get("website") or tags.get("contact:website") or "").split(";")[0].strip(),
        "stars": stars(tags),
        "addr_city": (tags.get("addr:city") or "").strip()[:60],
    }


def first_pass(source):
    """Collect lodging nodes and ways, and named places."""
    rows, ways, places, minor = [], [], [], []
    processor = osmium.FileProcessor(source, osmium.osm.NODE | osmium.osm.WAY)\
        .with_filter(osmium.filter.KeyFilter("tourism", "leisure", "place"))\
        .with_filter(osmium.filter.KeyFilter("name"))
    for obj in processor:
        tags = obj.tags
        if obj.is_node():
            place = tags.get("place")
            if place in PLACES:
                places.append((tags["name"], obj.location.lat, obj.location.lon))
            elif place in MINOR:
                minor.append((tags["name"], obj.location.lat, obj.location.lon))
            if kind_of(tags) and obj.location.valid():
                rows.append(dict(details(obj), ref=f"node/{obj.id}", lat=obj.location.lat, lon=obj.location.lon))
        elif kind_of(tags):
            ways.append(dict(details(obj), ref=f"way/{obj.id}", ids=[n.ref for n in obj.nodes]))
    return rows, ways, places, minor


def node_locations(source, needed):
    processor = osmium.FileProcessor(source, osmium.osm.NODE).with_filter(osmium.filter.IdFilter(needed))
    return {n.id: (n.location.lat, n.location.lon) for n in processor if n.location.valid()}


def km(lat1, lon1, lat2, lon2):
    dlat, dlon = math.radians(lat2 - lat1), math.radians(lon2 - lon1)
    a = math.sin(dlat / 2) ** 2 + math.cos(math.radians(lat1)) * math.cos(math.radians(lat2)) * math.sin(dlon / 2) ** 2
    return 6371 * 2 * math.asin(math.sqrt(a))


class Nearest:
    """Nearest named point on a coarse lat/lon grid."""

    def __init__(self, points):
        self.grid = {}
        for point in points:
            self.grid.setdefault((int(point[1] // CELL), int(point[2] // CELL)), []).append(point)

    def find(self, lat, lon, rings=1):
        cy, cx = int(lat // CELL), int(lon // CELL)
        for ring in range(1, rings + 1):
            near = [p for dy in range(-ring, ring + 1) for dx in range(-ring, ring + 1)
                    for p in self.grid.get((cy + dy, cx + dx), [])]
            if near:
                best = min(near, key=lambda p: km(lat, lon, p[1], p[2]))
                return best[0], km(lat, lon, best[1], best[2])
        return None, math.inf


def place_for(row, towns, minor):
    name, dist = towns.find(row["lat"], row["lon"])
    if name and dist <= MAX_KM:
        return name, "town"
    if row["addr_city"]:
        return row["addr_city"], "addr"
    name, dist = minor.find(row["lat"], row["lon"])
    if name and dist <= MAX_KM:
        return name, "minor"
    name, _ = towns.find(row["lat"], row["lon"], rings=60)
    return name, "far"


def main(source, target):
    rows, ways, places, minor = first_pass(source)
    locations = node_locations(source, {i for way in ways for i in way["ids"]})

    for way in ways:
        points = [locations[i] for i in way.pop("ids") if i in locations]
        if points:
            way["lat"] = sum(p[0] for p in points) / len(points)
            way["lon"] = sum(p[1] for p in points) / len(points)
            rows.append(way)

    towns, villages = Nearest(places), Nearest(minor)
    counts = {}
    with gzip.open(target, "wt", encoding="utf-8", newline="") as out:
        writer = csv.writer(out)
        writer.writerow(["ref", "name", "kind", "place", "lat", "lon", "address", "phone", "website", "stars"])
        for row in sorted(rows, key=lambda r: r["ref"]):
            place, how = place_for(row, towns, villages)
            if not place:
                continue
            counts[how] = counts.get(how, 0) + 1
            writer.writerow([row["ref"], row["name"], row["kind"], place, f"{row['lat']:.6f}", f"{row['lon']:.6f}",
                             row["address"], row["phone"], row["website"], row["stars"]])

    print(f"{sum(counts.values())} lodgings written of {len(rows)}; place source: {counts}")


if __name__ == "__main__":
    main(sys.argv[1], sys.argv[2])
