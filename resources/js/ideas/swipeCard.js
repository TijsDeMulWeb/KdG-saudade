const THRESHOLD = 90;

/**
 * Drag a card sideways (or use the arrow keys) to like or skip it.
 */
export function swipeCard(cardId) {
    return {
        startX: null,
        offset: 0,

        card: {
            ':style'() {
                return `transform: translateX(${this.offset}px) rotate(${this.offset / 20}deg)`;
            },
            '@pointerdown'(event) {
                this.startX = event.clientX;
                event.currentTarget.setPointerCapture(event.pointerId);
            },
            '@pointermove'(event) {
                if (this.startX !== null) {
                    this.offset = event.clientX - this.startX;
                }
            },
            '@pointerup'() {
                this.release();
            },
            '@pointercancel'() {
                this.startX = null;
                this.offset = 0;
            },
            '@keydown.left.prevent'() {
                this.$wire.swipe(cardId, false);
            },
            '@keydown.right.prevent'() {
                this.$wire.swipe(cardId, true);
            },
        },

        release() {
            const distance = this.offset;
            this.startX = null;

            if (Math.abs(distance) < THRESHOLD) {
                this.offset = 0;

                return;
            }

            this.offset = Math.sign(distance) * window.innerWidth;
            this.$wire.swipe(cardId, distance > 0);
        },
    };
}
