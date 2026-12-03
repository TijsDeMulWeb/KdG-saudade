export function createMap(L, element, center, zoom) {
    const map = L.map(element, { scrollWheelZoom: false }).setView(center, zoom);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    return map;
}

export function createPin(L, position) {
    return L.circleMarker(position, { radius: 10, color: '#093b46', fillColor: '#145260', fillOpacity: 0.9 });
}
