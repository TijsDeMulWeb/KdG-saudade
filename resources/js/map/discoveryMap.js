import { createMap } from './createMap';
import { createVenuePin } from './createVenuePin';
import { loadMapLibre } from './loadMapLibre';

/**
 * A map with a pin per venue, redrawn when the filter changes.
 */
export function discoveryMap(center, pins) {
    let maplibre = null;
    let map = null;
    let markers = [];

    return {
        pins,

        async init() {
            maplibre = await loadMapLibre();

            if (!this.$refs.map?.isConnected) {
                return;
            }

            map = createMap(maplibre, this.$refs.map, center, 12.5);
            this.draw();
        },

        update(next) {
            this.pins = next;
            this.draw();
        },

        draw() {
            if (!map) {
                return;
            }

            markers.forEach((marker) => marker.remove());
            markers = this.pins.map((pin) => createVenuePin(maplibre, pin).addTo(map));
            this.frame();
        },

        frame() {
            if (markers.length === 0) {
                return;
            }

            const bounds = new maplibre.LngLatBounds();
            markers.forEach((marker) => bounds.extend(marker.getLngLat()));
            map.fitBounds(bounds, { padding: 48, maxZoom: 14, duration: 0 });
        },

        destroy() {
            map?.remove();
        },
    };
}
