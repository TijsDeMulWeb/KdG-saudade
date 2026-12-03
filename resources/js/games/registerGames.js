import { locationGate } from './locationGate';

export function registerGames() {
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('locationGate', locationGate);
    });
}
