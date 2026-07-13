import { getHealth } from './api.js';
import { supportsCameraCapture } from './camera.js';
import { defaultMapCenter } from './map.js';
import { setScreen } from './state.js';

const telegramWebApp = window.Telegram?.WebApp;

function initializeTelegram() {
    if (!telegramWebApp) {
        return;
    }

    telegramWebApp.ready();
    telegramWebApp.expand();
}

async function boot() {
    setScreen('loading');
    initializeTelegram();

    try {
        await getHealth();
        console.info('EcoHunt initialized.', {
            cameraSupported: supportsCameraCapture(),
            defaultMapCenter,
        });
        setScreen('camera');
    } catch (error) {
        console.error(error);
        setScreen('loading');
    }
}

boot();
