"""Build database/data/lodgings.csv.gz from an OpenStreetMap extract of Indonesia.

Usage: python scripts/osm_lodgings.py indonesia-latest.osm.pbf database/data/lodgings.csv.gz
Needs pyosmium (pip install osmium). Reads the file twice and keeps only the
node locations it needs, so memory stays small.
"""
import csv
import gzip
import math
import sys

import osmium

LODGING = {"hotel", "motel", "guest_house", "hostel", "apartment", "chalet"}
PLACES = {"city", "town"}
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
    }


class FirstPass(osmium.SimpleHandler):
    """Collect lodging nodes, places, and the node ids that lodging ways need."""

    def __init__(self):
        super().__init__()
        self.rows, self.places, self.ways, self.needed = [], [], [], set()

    def node(self, n):
        tags = n.tags
        if tags.get("place") in PLACES and tags.get("name"):
            self.places.append((tags["name"], n.location.lat, n.location.lon))
        if kind_of(tags) and tags.get("name") and n.location.valid():
            self.rows.append(dict(details(n), ref=f"node/{n.id}", lat=n.location.lat, lon=n.location.lon))

    def way(self, w):
        if kind_of(w.tags) and w.tags.get("name"):
            ids = [node.ref for node in w.nodes]
            self.ways.append(dict(details(w), ref=f"way/{w.id}", ids=ids))
            self.needed.update(ids)


class SecondPass(osmium.SimpleHandler):
    def __init__(self, needed):
        super().__init__()
        self.needed, self.locations = needed, {}

    def node(self, n):
        if n.id in self.needed and n.location.valid():
            self.locations[n.id] = (n.location.lat, n.location.lon)


def km(lat1, lon1, lat2, lon2):
    dlat, dlon = math.radians(lat2 - lat1), math.radians(lon2 - lon1)
    a = math.sin(dlat / 2) ** 2 + math.cos(math.radians(lat1)) * math.cos(math.radians(lat2)) * math.sin(dlon / 2) ** 2
    return 6371 * 2 * math.asin(math.sqrt(a))


def main(source, target):
    first = FirstPass()
    first.apply_file(source)
    second = SecondPass(first.needed)
    second.apply_file(source)

    rows = first.rows
    for way in first.ways:
        points = [second.locations[i] for i in way.pop("ids") if i in second.locations]
        if points:
            way["lat"] = sum(p[0] for p in points) / len(points)
            way["lon"] = sum(p[1] for p in points) / len(points)
            rows.append(way)

    grid = {}
    for name, lat, lon in first.places:
        grid.setdefault((int(lat // CELL), int(lon // CELL)), []).append((name, lat, lon))

    written = 0
    with gzip.open(target, "wt", encoding="utf-8", newline="") as out:
        writer = csv.writer(out)
        writer.writerow(["ref", "name", "kind", "place", "lat", "lon", "address", "phone", "website", "stars"])
        for row in sorted(rows, key=lambda r: r["ref"]):
            cy, cx = int(row["lat"] // CELL), int(row["lon"] // CELL)
            near = [p for dy in (-1, 0, 1) for dx in (-1, 0, 1) for p in grid.get((cy + dy, cx + dx), [])]
            best = min(near, key=lambda p: km(row["lat"], row["lon"], p[1], p[2]), default=None)
            if not best or km(row["lat"], row["lon"], best[1], best[2]) > MAX_KM:
                continue
            writer.writerow([row["ref"], row["name"], row["kind"], best[0], f"{row['lat']:.6f}", f"{row['lon']:.6f}",
                             row["address"], row["phone"], row["website"], row["stars"]])
            written += 1

    print(f"{written} lodgings written, {len(rows) - written} without a nearby city or town")


if __name__ == "__main__":
    main(sys.argv[1], sys.argv[2])
