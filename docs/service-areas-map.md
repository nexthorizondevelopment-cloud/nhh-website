# Service Areas map (theme 0.6.9)

**Where:** /service-areas/, section "Where we build" (anchor `#map`), right under the page header.

## How it works
- The towns and neighborhoods are a plain list of links in a Custom HTML block. Each `<li>` carries `data-lat`, `data-lng`, `data-kind` (`town`, `hood`, `office`) and `data-name`.
- `assets/js/service-map.js` turns each item into a marker on a Leaflet 1.9.4 map (vendored in `assets/vendor/leaflet/`, BSD-2 licence). Without JavaScript, the list still works.
- Leaflet and the map script load only on pages that contain a `.nhh-map` block.
- Interaction:
  - Filters: All / Towns / Neighborhoods.
  - Hovering a list item highlights its pin, and the dot button flies the map to the pin.
  - Popups link to the town or neighborhood page.
  - Scroll-wheel zoom stays off until the map is clicked, so the page scrolls normally.
- On phones the town labels are hidden; tapping a pin opens its popup.
- The shaded area is a hull around the 10 towns with about 5.5 km of padding. It is generated in `tools/pages/service_map.py`.

## Map tiles
- OpenStreetMap standard tiles, softened with a CSS filter, with the required "© OpenStreetMap contributors" credit.
- CARTO's free basemaps now need an API key, so they were not used.
- OpenStreetMap's tile policy allows light use like this. If traffic grows, switch `TILE_URL` to a keyed provider (MapTiler or Stadia) in `service-map.js`.

## Coordinates (OpenStreetMap / Nominatim, checked 2026-12-07)
- **Towns:** town centres.
- **Lake Hickory:** the lake's mapped centre.
- **Neighborhoods:** a point inside each one:
  - Sailview clubhouse street (Silver Jade Dr). Sailview South shares this pin.
  - Harbor Oaks Dr.
  - Westport Golf Club.
  - Verdict Ridge Golf & Country Club.
  - Pebble Bay Dr.
  - Peninsula Club.
  - Trump National (The Point).
  - Magnolia Farms Ln / Kemp Rd area (The Farms).
- **Office:** Townsend Dr, Denver. This is the street; the exact address did not geocode.

## To change
Edit the list in the block editor: add or remove an `<li>` with its coordinates. Labels on the left side use `data-label="left"`.

## Communities page map (theme 0.6.12)
- /communities/ has a "Find your neighborhood" map, placed above the neighborhood list.
- It uses the same component with `data-labels="hood"`: the 8 neighborhood pins are labeled, along with the office.
- The map fits to Lake Norman. There is no shaded area and no filter buttons.
