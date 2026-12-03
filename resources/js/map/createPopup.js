/**
 * Built from DOM nodes, so names typed by venues are never read as HTML.
 */
export function createPopup(venue) {
    const popup = document.createElement('div');

    const link = document.createElement('a');
    link.href = venue.url;
    link.textContent = venue.name;
    link.className = 'font-semibold';
    popup.append(link);

    if (venue.next) {
        const next = document.createElement('div');
        next.textContent = venue.next;
        popup.append(next);
    }

    return popup;
}
