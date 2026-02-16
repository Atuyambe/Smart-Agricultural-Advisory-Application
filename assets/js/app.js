/**
 * app.js - Client-side logic for Kyera Farm Advisory
 */

document.addEventListener('DOMContentLoaded', () => {
    const refreshBtn = document.getElementById('refresh-btn');
    const loadingOverlay = document.getElementById('loading-overlay');

    // UI Elements
    const tempEl = document.getElementById('current-temp');
    const humidityEl = document.getElementById('current-humidity');
    const rainEl = document.getElementById('current-rain');
    const descEl = document.getElementById('weather-desc');
    const iconEl = document.getElementById('weather-icon');
    const alertsContainer = document.getElementById('alerts-container');
    const adviceContainer = document.getElementById('advice-container');

    const fetchAdvisory = async () => {
        loadingOverlay.style.display = 'flex';

        try {
            const response = await fetch('api.php');
            if (!response.ok) throw new Error('Network response was not ok');

            const data = await response.json();
            updateUI(data);
        } catch (error) {
            console.error('Error fetching advisory:', error);
            alertsContainer.innerHTML = `<div class="alert alert-danger">Failed to fetch data. Please try again later.</div>`;
        } finally {
            loadingOverlay.style.display = 'none';
        }
    };

    const updateUI = (data) => {
        // Update Weather
        tempEl.textContent = `${Math.round(data.current.temp)}°C`;
        humidityEl.textContent = `${data.current.humidity}%`;
        rainEl.textContent = `${data.current.rainfall}mm`;
        descEl.textContent = data.weather_desc;

        if (data.weather_icon) {
            iconEl.src = `https://openweathermap.org/img/wn/${data.weather_icon}@2x.png`;
            iconEl.style.display = 'inline-block';
        }

        // Update Alerts
        alertsContainer.innerHTML = '';
        adviceContainer.innerHTML = '';

        if (data.alerts && data.alerts.length > 0) {
            data.alerts.forEach(alert => {
                // Alert card
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${alert.severity} alert-item border-0 shadow-sm d-flex align-items-center`;

                let icon = 'info-circle';
                if (alert.severity === 'danger') icon = 'exclamation-triangle';
                if (alert.severity === 'warning') icon = 'exclamation-circle';
                if (alert.severity === 'success') icon = 'check-circle';

                alertDiv.innerHTML = `
                    <i class="fas fa-${icon} fa-2x me-3"></i>
                    <div>
                        <strong>${alert.type}</strong> (${alert.crop})<br>
                        <small>${alert.message}</small>
                    </div>
                `;
                alertsContainer.appendChild(alertDiv);

                // Advice card
                if (alert.advice) {
                    const adviceDiv = document.createElement('div');
                    adviceDiv.className = 'card advice-card p-3 mb-3 shadow-sm';
                    adviceDiv.innerHTML = `
                        <h6 class="text-success mb-2">${alert.type} Advice</h6>
                        <p class="mb-0">${alert.advice}</p>
                    `;
                    adviceContainer.appendChild(adviceDiv);
                }
            });
        } else {
            alertsContainer.innerHTML = '<div class="text-center text-muted py-5"><p>No active alerts.</p></div>';
            adviceContainer.innerHTML = '<p class="text-muted">No specific advice at this time.</p>';
        }
    };

    refreshBtn.addEventListener('click', fetchAdvisory);

    // Initial fetch
    fetchAdvisory();
});
