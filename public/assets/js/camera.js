export function supportsCameraCapture() {
    return Boolean(navigator.mediaDevices?.getUserMedia);
}
