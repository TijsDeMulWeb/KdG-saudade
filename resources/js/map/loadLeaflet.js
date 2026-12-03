/**
 * Leaflet is only downloaded on pages that show a map.
 */
export async function loadLeaflet() {
    const [leaflet] = await Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]);

    return leaflet.default;
}
