export function currentTheme() {
    return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
}

/**
 * Calls back whenever the appearance setting switches the theme.
 */
export function onThemeChange(callback) {
    let theme = currentTheme();

    const observer = new MutationObserver(() => {
        if (currentTheme() !== theme) {
            theme = currentTheme();
            callback(theme);
        }
    });

    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

    return () => observer.disconnect();
}
