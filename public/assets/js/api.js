export async function getHealth() {
    const response = await fetch('./api/health.php', {
        headers: {
            Accept: 'application/json',
        },
    });

    if (!response.ok) {
        throw new Error('EcoHunt health check failed.');
    }

    return response.json();
}
