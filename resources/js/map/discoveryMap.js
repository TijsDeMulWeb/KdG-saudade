import { createMap } from './createMap';
import { createVenuePin } from './createVenuePin';
import { loadLeaflet } from './loadLeaflet';

/**
 * A map with a pin per venue, redrawn when the filter changes.
 */
export function discoveryMap(center, pins) {
    let L = null;
    let map = null;
    let layer = null;

    return {
        pins,

        async init() {
            L = await loadLeaflet();

            if (!this.$refs.map?.isConnected) {
                return;
            }

            map = createMap(L, this.$refs.map, center, 13);
            layer = L.layerGroup().addTo(map);
            this.draw();
        },

        update(next) {
            this.pins = next;
            this.draw();
        },

        draw() {
            if (!layer) {
                return;
            }

            layer.clearLayers();
            this.pins.forEach((pin) => createVenuePin(L, pin).addTo(layer));
        },

        destroy() {
            map?.remove();
        },
    };
}
