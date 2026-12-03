import { locate } from './locate';

const PERMISSION_DENIED = 1;

/**
 * Fills in where the player is right before a form is sent.
 */
export function locationGate(messages) {
    return {
        busy: false,
        error: '',

        async send(event) {
            const form = event.target;
            this.busy = true;
            this.error = '';

            try {
                const { latitude, longitude, accuracy } = await locate();

                form.elements.latitude.value = latitude;
                form.elements.longitude.value = longitude;
                form.elements.accuracy.value = accuracy;
                form.submit();
            } catch (error) {
                this.error = error.code === PERMISSION_DENIED ? messages.denied : messages.unavailable;
                this.busy = false;
            }
        },
    };
}
