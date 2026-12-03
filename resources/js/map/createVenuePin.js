import { createPin } from './createPin';
import { createPopup } from './createPopup';

export function createVenuePin(maplibre, venue) {
    const pin = createPin(maplibre, [venue.latitude, venue.longitude], { featured: venue.featured });

    pin.getElement().setAttribute('aria-label', venue.name);

    return pin.setPopup(new maplibre.Popup({ offset: 22, closeButton: false }).setDOMContent(createPopup(venue)));
}
