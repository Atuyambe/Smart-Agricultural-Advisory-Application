<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kyera Farm Advisory Dashboard</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .navbar { background-color: #2e7d32; }
        .weather-card { background: linear-gradient(to right, #56ab2f, #a8e063); color: white; border: none; }
        .stat-val { font-size: 1.5rem; font-weight: bold; }
        .alert-item { border-radius: 10px; margin-bottom: 15px; }
        .btn-refresh { border-radius: 20px; }
        .advice-card { border-left: 5px solid #2e7d32; }
        #loading-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,0.8); display: flex;
            justify-content: center; align-items: center; z-index: 9999;
            display: none;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-seedling me-2"></i> Kyera Farm Smart Advisory
            </a>
        </div>
    </nav>

    <div id="loading-overlay">
        <div class="spinner-border text-success" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            <!-- Weather Widget -->
            <div class="col-md-5">
                <div class="card weather-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i> Mbarara, Uganda</h5>
                        <button id="refresh-btn" class="btn btn-sm btn-light btn-refresh">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                    <div class="text-center my-3">
                        <img id="weather-icon" src="" alt="Weather Icon" style="width: 80px; display:none;">
                        <h1 class="display-3 mb-0" id="current-temp">--°C</h1>
                        <p class="text-capitalize" id="weather-desc">Fetching data...</p>
                    </div>
                    <div class="row text-center mt-3">
                        <div class="col-6">
                            <i class="fas fa-tint mb-1"></i>
                            <div class="stat-val" id="current-humidity">--%</div>
                            <small>Humidity</small>
                        </div>
                        <div class="col-6">
                            <i class="fas fa-cloud-showers-heavy mb-1"></i>
                            <div class="stat-val" id="current-rain">--mm</div>
                            <small>Rainfall (3h)</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Smart Alert Panel -->
            <div class="col-md-7">
                <div class="card p-4 h-100 shadow-sm alert-panel">
                    <h5 class="mb-4"><i class="fas fa-bell me-2"></i> Agricultural Alerts</h5>
                    <div id="alerts-container">
                        <div class="text-center text-muted py-5">
                            <p>No active alerts. Click refresh to check.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preventive Advice Section -->
            <div class="col-12">
                <div class="card p-4 shadow-sm advice-section">
                    <h5 class="mb-3 text-success"><i class="fas fa-lightbulb me-2"></i> Preventive Advice</h5>
                    <div id="advice-container">
                        <p class="text-muted">Advice will appear based on triggered alerts.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 text-muted border-top bg-white">
        <small>© 2024 Kyera Agricultural Farm Advisory System | Mbarara</small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom App JS -->
    <script src="assets/js/app.js"></script>
</body>
</html>
