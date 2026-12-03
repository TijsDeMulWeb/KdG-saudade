/**
 * MapLibre is only downloaded on pages that show a map.
 */
export async function loadMapLibre() {
    const [maplibre, worker] = await Promise.all([
        import('maplibre-gl'),
        import('maplibre-gl/dist/maplibre-gl-worker.mjs?worker&url'),
        import('maplibre-gl/dist/maplibre-gl.css'),
    ]);

    maplibre.setWorkerUrl(worker.default);

    return maplibre;
}
