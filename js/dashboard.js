document.addEventListener('DOMContentLoaded', () => {
    // Temperature Chart
    const ctxTemp = document.getElementById('tempChart').getContext('2d');
    new Chart(ctxTemp, {
        type: 'line',
        data: {
            labels: ['1880', '1900', '1920', '1940', '1960', '1980', '2000', '2020'],
            datasets: [{
                label: 'Global Temperature Anomaly (°C)',
                data: [-0.2, -0.1, 0.0, 0.1, 0.2, 0.4, 0.6, 0.9],
                borderColor: '#d32f2f',
                tension: 0.1
            }]
        }
    });

    // CO2 Chart
    const ctxCO2 = document.getElementById('co2Chart').getContext('2d');
    new Chart(ctxCO2, {
        type: 'bar',
        data: {
            labels: ['1960', '1970', '1980', '1990', '2000', '2010', '2020'],
            datasets: [{
                label: 'Atmospheric CO₂ (ppm)',
                data: [317, 326, 339, 354, 369, 390, 414],
                backgroundColor: '#2e7d32'
            }]
        }
    });
});