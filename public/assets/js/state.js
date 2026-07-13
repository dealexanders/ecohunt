export const screens = Object.freeze({
    loading: 'screen-loading',
    camera: 'screen-camera',
    metadata: 'screen-metadata',
    map: 'screen-map',
    success: 'screen-success',
});

export const appState = {
    currentScreen: 'loading',
    photo: null,
    metadata: {
        category: '',
        description: '',
    },
    location: null,
};

export function setScreen(name) {
    appState.currentScreen = name;

    Object.entries(screens).forEach(([screenName, elementId]) => {
        const element = document.getElementById(elementId);

        if (element) {
            element.hidden = screenName !== name;
        }
    });
}
