import { createMap, createPin } from './createMap';
import { loadLeaflet } from './loadLeaflet';

const ANTWERP = [51.2194, 4.4025];

/**
 * Click on the map to fill in the latitude and longitude fields.
 */
export function locationPicker(latitude, longitude) {
    let map = null;
    let pin = null;

    return {
        latitude: latitude ?? '',
        longitude: longitude ?? '',

        async init() {
            const L = await loadLeaflet();

            if (!this.$refs.map?.isConnected) {
                return;
            }

            const position = this.position();
            map = createMap(L, this.$refs.map, position ?? ANTWERP, position ? 16 : 13);

            const showPin = () => {
                const next = this.position();
                pin?.remove();
                pin = next ? createPin(L, next).addTo(map) : null;
            };

            map.on('click', ({ latlng }) => {
                this.latitude = latlng.lat.toFixed(6);
                this.longitude = latlng.lng.toFixed(6);
            });

            this.$watch('latitude', showPin);
            this.$watch('longitude', showPin);
            showPin();
        },

        position() {
            const position = [Number.parseFloat(this.latitude), Number.parseFloat(this.longitude)];

            return position.every(Number.isFinite) ? position : null;
        },

        destroy() {
            map?.remove();
        },
    };
}
