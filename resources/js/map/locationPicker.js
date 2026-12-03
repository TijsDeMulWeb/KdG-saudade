import { createMap, toLngLat } from './createMap';
import { createPin } from './createPin';
import { loadMapLibre } from './loadMapLibre';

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
            const maplibre = await loadMapLibre();

            if (!this.$refs.map?.isConnected) {
                return;
            }

            const position = this.position();
            map = createMap(maplibre, this.$refs.map, position ?? ANTWERP, position ? 15 : 12.5);

            const showPin = () => {
                const next = this.position();
                pin?.remove();
                pin = next ? createPin(maplibre, next).addTo(map) : null;

                if (next && !map.getBounds().contains(toLngLat(next))) {
                    map.easeTo({ center: toLngLat(next) });
                }
            };

            map.on('click', ({ lngLat }) => {
                this.latitude = lngLat.lat.toFixed(6);
                this.longitude = lngLat.lng.toFixed(6);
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
