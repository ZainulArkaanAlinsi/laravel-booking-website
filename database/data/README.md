# Lodging directory snapshot

`lodgings.csv.gz` holds lodgings in Indonesia taken from OpenStreetMap
(`tourism=hotel|motel|guest_house|hostel|apartment|chalet` and `leisure=resort`).
Each lodging is assigned a place, first match wins: the nearest city or town within 25 km, the `addr:city` tag, the nearest village, suburb or island within 25 km, then the nearest city or town at any distance. No lodging is dropped.

Make it with `scripts/osm_lodgings.py` from a Geofabrik extract, then load it with
`php artisan lodgings:import`. The Docker image loads it on start when the table is empty.

## Licence

The data is © OpenStreetMap contributors and is available under the
Open Database License (ODbL) 1.0: https://opendatacommons.org/licenses/odbl/1-0/ .
This file and the snapshot are a derivative database and stay under the ODbL,
separately from the application code. Attribution: https://www.openstreetmap.org/copyright
