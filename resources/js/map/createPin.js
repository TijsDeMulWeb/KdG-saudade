import { toLngLat } from './createMap';

/**
 * A pin shaped like a coaster with the logo printed on it.
 */
export function createPin(maplibre, position, { featured = false } = {}) {
    const element = document.createElement('div');
    element.className = featured ? 'map-pin map-pin-featured' : 'map-pin';

    const logo = document.createElement('img');
    logo.src = '/favicon.svg';
    logo.alt = '';
    element.append(logo);

    return new maplibre.Marker({ element }).setLngLat(toLngLat(position));
}
