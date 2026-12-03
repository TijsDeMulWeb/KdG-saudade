import { createMap } from './createMap';
import { createPin } from './createPin';
import { loadMapLibre } from './loadMapLibre';

export function venueMap(latitude, longitude) {
    let map = null;

    return {
        async init() {
            const maplibre = await loadMapLibre();

            if (!this.$refs.map?.isConnected) {
                return;
            }

            map = createMap(maplibre, this.$refs.map, [latitude, longitude], 15);
            createPin(maplibre, [latitude, longitude]).addTo(map);
        },

        destroy() {
            map?.remove();
        },
    };
}
