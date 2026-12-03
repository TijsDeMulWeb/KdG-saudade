/**
 * Asks the browser for a fresh, precise position.
 */
export function locate() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(new Error('Geolocation is not supported.'));

            return;
        }

        navigator.geolocation.getCurrentPosition(({ coords }) => resolve(coords), reject, {
            enableHighAccuracy: true,
            maximumAge: 0,
            timeout: 15000,
        });
    });
}
