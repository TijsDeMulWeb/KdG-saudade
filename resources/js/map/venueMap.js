import { createMap, createPin } from './createMap';
import { loadLeaflet } from './loadLeaflet';

export function venueMap(latitude, longitude) {
    let map = null;

    return {
        async init() {
            const L = await loadLeaflet();

            if (!this.$refs.map?.isConnected) {
                return;
            }

            map = createMap(L, this.$refs.map, [latitude, longitude], 16);
            createPin(L, [latitude, longitude]).addTo(map);
        },

        destroy() {
            map?.remove();
        },
    };
}
