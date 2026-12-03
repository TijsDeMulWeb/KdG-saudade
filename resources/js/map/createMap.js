import { currentTheme, onThemeChange } from '../utils/theme';
import { mapStyle } from './mapStyle';

/**
 * Positions are [latitude, longitude] everywhere in the app; MapLibre wants them the other way around.
 */
export function toLngLat([latitude, longitude]) {
    return [longitude, latitude];
}

export function createMap(maplibre, element, center, zoom) {
    const map = new maplibre.Map({
        container: element,
        style: mapStyle(currentTheme()),
        center: toLngLat(center),
        zoom,
        cooperativeGestures: false,
        dragRotate: false,
        pitchWithRotate: false,
        attributionControl: { compact: true },
    });

    map.scrollZoom.disable();
    map.touchZoomRotate.disableRotation();
    map.addControl(new maplibre.NavigationControl({ showCompass: false }), 'top-left');

    // The credits start folded away behind their button, so they don't cover a small map.
    map.once('load', () => element.querySelector('.maplibregl-ctrl-attrib')?.classList.remove('maplibregl-compact-show'));

    const stopWatching = onThemeChange((theme) => map.setStyle(mapStyle(theme)));
    map.once('remove', stopWatching);

    return map;
}
