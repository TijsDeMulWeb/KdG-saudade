import { createPin } from './createMap';
import { createPopup } from './createPopup';

export function createVenuePin(L, venue) {
    const position = [venue.latitude, venue.longitude];
    const pin = venue.featured
        ? L.circleMarker(position, { radius: 15, weight: 4, color: '#b45309', fillColor: '#fbbf24', fillOpacity: 1 })
        : createPin(L, position);

    return pin.bindPopup(createPopup(venue));
}
