const PALETTES = {
    light: {
        land: '#e6e3d9',
        green: '#c6d3b4',
        water: '#2b7482',
        waterName: '#eef6f6',
        building: '#d9d5c8',
        casing: '#cbc7ba',
        road: '#fbfaf6',
        text: '#35575d',
        halo: '#f4f2ec',
    },
    dark: {
        land: '#0c3a44',
        green: '#2a6650',
        water: '#03171c',
        waterName: '#8cc3cb',
        building: '#155260',
        casing: '#062a32',
        road: '#4f8f99',
        text: '#d5e4e3',
        halo: '#08333c',
    },
};

const MAJOR_ROADS = ['motorway', 'trunk', 'primary', 'secondary'];
const MINOR_ROADS = ['tertiary', 'minor', 'service'];

const roads = (id, classes, color, width, minzoom = 0) => ({
    id,
    type: 'line',
    source: 'openmaptiles',
    'source-layer': 'transportation',
    minzoom,
    filter: ['in', ['get', 'class'], ['literal', classes]],
    layout: { 'line-cap': 'round', 'line-join': 'round' },
    paint: { 'line-color': color, 'line-width': ['interpolate', ['exponential', 1.5], ['zoom'], 10, width / 6, 18, width * 4] },
});

const labels = (id, sourceLayer, color, halo, extra = {}) => ({
    id,
    type: 'symbol',
    source: 'openmaptiles',
    'source-layer': sourceLayer,
    ...extra,
    layout: {
        'text-field': ['coalesce', ['get', 'name:nl'], ['get', 'name']],
        'text-font': ['Noto Sans Bold'],
        'text-size': 12,
        ...extra.layout,
    },
    paint: { 'text-color': color, 'text-halo-color': halo, 'text-halo-width': 1.5 },
});

/**
 * Our own map, printed in the same inks as the rest of the app.
 * Tiles come from OpenFreeMap, which needs no key.
 */
export function mapStyle(theme) {
    const colors = PALETTES[theme];
    const fill = (id, sourceLayer, color) => ({ id, type: 'fill', source: 'openmaptiles', 'source-layer': sourceLayer, paint: { 'fill-color': color } });

    return {
        version: 8,
        glyphs: 'https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf',
        sources: {
            openmaptiles: { type: 'vector', url: 'https://tiles.openfreemap.org/planet' },
        },
        layers: [
            { id: 'land', type: 'background', paint: { 'background-color': colors.land } },
            fill('wood', 'landcover', colors.green),
            fill('park', 'park', colors.green),
            fill('water', 'water', colors.water),
            { ...fill('building', 'building', colors.building), minzoom: 14 },
            roads('minor-casing', MINOR_ROADS, colors.casing, 3.4, 12),
            roads('major-casing', MAJOR_ROADS, colors.casing, 5.4),
            roads('minor', MINOR_ROADS, colors.road, 2.4, 12),
            roads('major', MAJOR_ROADS, colors.road, 4),
            labels('water-name', 'water_name', colors.waterName, colors.water),
            labels('street-name', 'transportation_name', colors.text, colors.halo, { minzoom: 14, layout: { 'symbol-placement': 'line' } }),
            labels('place-name', 'place', colors.text, colors.halo, {
                filter: ['in', ['get', 'class'], ['literal', ['city', 'town', 'suburb', 'neighbourhood', 'quarter']]],
                layout: { 'text-size': 13 },
            }),
        ],
    };
}
