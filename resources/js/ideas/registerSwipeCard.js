import { swipeCard } from './swipeCard';

export function registerSwipeCard() {
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('swipeCard', swipeCard);
    });
}
