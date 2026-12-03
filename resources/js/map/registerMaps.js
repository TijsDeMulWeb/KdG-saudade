import { locationPicker } from './locationPicker';
import { venueMap } from './venueMap';

export function registerMaps() {
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('locationPicker', locationPicker);
        window.Alpine.data('venueMap', venueMap);
    });
}
