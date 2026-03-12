<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climate Dashboard - Climate Portal</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Base reset and global styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f9f9f9;
            color: #333;
            line-height: 1.6;
        }
        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
        }
        /* Header & Navbar */
        header {
            background: #1b5e20;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
            flex-wrap: wrap;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        nav a:hover, nav a.active {
            background: #2e7d32;
        }
        .btn-logout {
            background: #ffb300;
            color: #1b5e20 !important;
            font-weight: bold;
        }
        /* Footer */
        footer {
            background: #1b5e20;
            color: white;
            padding: 40px 20px 20px;
            text-align: center;
            margin-top: 60px;
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 30px;
        }
        .footer-col {
            flex: 1 1 200px;
        }
        .footer-col h4 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            border-bottom: 2px solid #ffb300;
            display: inline-block;
            padding-bottom: 5px;
        }
        .footer-col ul {
            list-style: none;
        }
        .footer-col li {
            margin-bottom: 8px;
        }
        .footer-col a {
            color: white;
            text-decoration: none;
        }
        .social-icons span {
            background: #2e7d32;
            padding: 8px 12px;
            border-radius: 4px;
            margin: 0 5px;
            display: inline-block;
        }
        .copyright {
            border-top: 1px solid #6a9c6a;
            padding-top: 20px;
            font-size: 0.9rem;
        }
        /* Hero Section */
        .dashboard-hero {
            height: 40vh;
            background-image: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-1.2.1&auto=format&fit=crop&w=1440&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 40, 0, 0.65);
        }
        .hero-content {
            position: relative;
            color: white;
            max-width: 800px;
            padding: 20px;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
        }
        .hero-content p {
            font-size: 1.3rem;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }
        /* Intro Section */
        .intro {
            background: #f0f7f4;
            padding: 50px 20px;
            text-align: center;
        }
        .intro h2 {
            font-size: 2.5rem;
            color: #1b5e20;
            border-bottom: 4px solid #1b5e20;
            display: inline-block;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .intro p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            color: #2d2d2d;
        }
        /* Key Metrics Cards */
        .metrics {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 40px 20px;
            background: white;
        }
        .metric-card {
            background: linear-gradient(145deg, #e3f2fd, #bbdefb);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(21,101,192,0.2);
            flex: 1 1 200px;
            max-width: 250px;
            border-bottom: 5px solid #1565c0;
        }
        .metric-card h3 {
            font-size: 1.5rem;
            color: #0d47a1;
            margin-bottom: 15px;
        }
        .metric-value {
            font-size: 3rem;
            font-weight: bold;
            color: #1b5e20;
            margin-bottom: 5px;
        }
        .metric-unit {
            color: #2e7d32;
            font-weight: 600;
        }
        /* Chart Sections */
        .chart-section {
            padding: 60px 20px;
            background: white;
        }
        .chart-section:nth-child(even) {
            background: #f0f7f4;
        }
        .chart-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,40,0,0.1);
        }
        .chart-container h2 {
            font-size: 2rem;
            color: #1b5e20;
            margin-bottom: 20px;
            text-align: center;
        }
        .chart-wrapper {
            height: 400px;
            margin: 20px 0;
        }
        .chart-note {
            text-align: center;
            color: #555;
            font-style: italic;
            margin-top: 10px;
        }
        /* Image Gallery */
        .image-gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 40px 20px;
            background: #e3f2fd;
        }
        .gallery-item {
            flex: 1 1 300px;
            max-width: 350px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s;
        }
        .gallery-item img:hover {
            transform: scale(1.05);
        }
        .gallery-caption {
            background: white;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            color: #1b5e20;
        }
        /* Data Table */
        .data-table-section {
            padding: 60px 20px;
            background: white;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .data-table th {
            background: #1b5e20;
            color: white;
            padding: 12px;
            font-weight: 600;
        }
        .data-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        .data-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .data-table tr:hover {
            background: #e3f2fd;
        }
        /* Call to Action */
        .cta {
            background: #1b5e20;
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        .cta p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        .cta .btn {
            background: #ffb300;
            color: #1b5e20;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2rem;
            display: inline-block;
            transition: background 0.3s;
        }
        .cta .btn:hover {
            background: #ffa000;
        }
        /* Welcome message (optional) */
        .welcome-message {
            text-align: center;
            margin: 20px 0;
            font-size: 1.5rem;
            color: #1b5e20;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.5rem; }
            .metric-card { max-width: 100%; }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">ClimatePortal</div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="causes.html">Causes</a></li>
                <li><a href="effects.html">Effects</a></li>
                <li><a href="solutions.html">Solutions</a></li>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="auth/logout.php" class="btn-logout">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Optional welcome message -->
        <div class="welcome-message">
            Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!
        </div>

        <!-- Hero Section -->
        <section class="dashboard-hero">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Climate Data Dashboard</h1>
                <p>Explore real-time and historical climate indicators</p>
            </div>
        </section>

        <!-- Intro -->
        <section class="intro">
            <div class="container">
                <h2>Tracking Our Changing Planet</h2>
                <p>Scientists use a variety of metrics to monitor climate change. Here are some of the most critical indicators, updated with the latest available data.</p>
            </div>
        </section>

        <!-- Key Metrics Cards -->
        <section class="metrics">
            <div class="metric-card">
                <h3>CO₂ Concentration</h3>
                <div class="metric-value">421</div>
                <div class="metric-unit">ppm</div>
                <p>May 2023</p>
            </div>
            <div class="metric-card">
                <h3>Global Temp. Anomaly</h3>
                <div class="metric-value">+1.2</div>
                <div class="metric-unit">°C</div>
                <p>vs. pre-industrial</p>
            </div>
            <div class="metric-card">
                <h3>Arctic Sea Ice</h3>
                <div class="metric-value">4.2</div>
                <div class="metric-unit">million km²</div>
                <p>September minimum</p>
            </div>
            <div class="metric-card">
                <h3>Sea Level Rise</h3>
                <div class="metric-value">+9.8</div>
                <div class="metric-unit">cm since 1993</div>
                <p>Global average</p>
            </div>
        </section>

        <!-- Chart 1: CO₂ over time -->
        <section class="chart-section">
            <div class="chart-container">
                <h2>Atmospheric CO₂ (ppm) - 1960 to Present</h2>
                <div class="chart-wrapper">
                    <canvas id="co2Chart"></canvas>
                </div>
                <p class="chart-note">Source: NOAA / Scripps Institution of Oceanography</p>
            </div>
        </section>

        <!-- Chart 2: Global Temperature Anomaly -->
        <section class="chart-section">
            <div class="chart-container">
                <h2>Global Temperature Anomaly (°C) - 1880 to Present</h2>
                <div class="chart-wrapper">
                    <canvas id="tempChart"></canvas>
                </div>
                <p class="chart-note">Source: NASA GISS</p>
            </div>
        </section>

        <!-- Chart 3: Sea Level Rise -->
        <section class="chart-section">
            <div class="chart-container">
                <h2>Sea Level Rise (cm) - 1993 to Present</h2>
                <div class="chart-wrapper">
                    <canvas id="seaLevelChart"></canvas>
                </div>
                <p class="chart-note">Source: NASA / NOAA satellite data</p>
            </div>
        </section>

        <!-- Chart 4: Arctic Sea Ice Extent -->
        <section class="chart-section">
            <div class="chart-container">
                <h2>Arctic Sea Ice Minimum Extent (million km²) - 1979 to Present</h2>
                <div class="chart-wrapper">
                    <canvas id="iceChart"></canvas>
                </div>
                <p class="chart-note">Source: NSIDC</p>
            </div>
        </section>

        <!-- Image Gallery: Climate Monitoring -->
        <section class="image-gallery">
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Climate research station">
                <div class="gallery-caption">Mauna Loa Observatory, Hawaii</div>
            </div>
            <div class="gallery-item">
                <img src="images/satelite monitoring.jpg" alt="Satellite">
                <div class="gallery-caption">Satellite monitoring</div>
            </div>
            <div class="gallery-item">
                <img src="images/glaciers measurement.jpg" alt="Glacier measurement">
                <div class="gallery-caption">Glacier mass balance</div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Forest research">
                <div class="gallery-caption">Forest carbon flux tower</div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Weather balloon">
                <div class="gallery-caption">Weather balloon launch</div>
            </div>
            <div class="gallery-item">
                <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Earth from space">
                <div class="gallery-caption">Earth observation</div>
            </div>
        </section>

        <!-- Data Table: Top CO₂ Emitters -->
        <section class="data-table-section">
            <div class="container">
                <h2 style="font-size: 2rem; color: #1b5e20; text-align: center; margin-bottom: 30px;">Top CO₂ Emitting Countries (2022)</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Country</th>
                            <th>Emissions (Mt CO₂)</th>
                            <th>Per Capita (t CO₂)</th>
                            <th>Share of Global</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>China</td><td>11,397</td><td>8.0</td><td>30.9%</td></tr>
                        <tr><td>United States</td><td>5,057</td><td>15.2</td><td>13.7%</td></tr>
                        <tr><td>India</td><td>2,693</td><td>1.9</td><td>7.3%</td></tr>
                        <tr><td>Russia</td><td>1,792</td><td>12.4</td><td>4.9%</td></tr>
                        <tr><td>Japan</td><td>1,067</td><td>8.6</td><td>2.9%</td></tr>
                        <tr><td>Germany</td><td>676</td><td>8.1</td><td>1.8%</td></tr>
                        <tr><td>Iran</td><td>648</td><td>7.7</td><td>1.8%</td></tr>
                        <tr><td>South Korea</td><td>610</td><td>11.8</td><td>1.7%</td></tr>
                        <tr><td>Saudi Arabia</td><td>584</td><td>16.7</td><td>1.6%</td></tr>
                        <tr><td>Indonesia</td><td>567</td><td>2.1</td><td>1.5%</td></tr>
                    </tbody>
                </table>
                <p style="text-align: center; margin-top: 20px; color: #555;">Source: Global Carbon Project</p>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="cta">
            <h2>Knowledge is Power</h2>
            <p>Understanding the data helps us make informed decisions. Explore our solutions page to see what you can do.</p>
            <a href="solutions.html" class="btn">Explore Solutions</a>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h4>ClimatePortal</h4>
                <p>Empowering change through knowledge and action since 2015.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="about.html">About</a></li>
                    <li><a href="causes.html">Causes</a></li>
                    <li><a href="effects.html">Effects</a></li>
                    <li><a href="solutions.html">Solutions</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <span>FB</span>
                    <span>TW</span>
                    <span>IG</span>
                    <span>LI</span>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 Climate Portal. All rights reserved.
        </div>
    </footer>

    <!-- JavaScript for Charts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // CO₂ Chart
            const ctxCO2 = document.getElementById('co2Chart').getContext('2d');
            new Chart(ctxCO2, {
                type: 'line',
                data: {
                    labels: ['1960', '1970', '1980', '1990', '2000', '2010', '2020', '2023'],
                    datasets: [{
                        label: 'CO₂ concentration (ppm)',
                        data: [317, 326, 339, 354, 369, 390, 414, 421],
                        borderColor: '#d32f2f',
                        backgroundColor: 'rgba(211, 47, 47, 0.1)',
                        tension: 0.1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Temperature Anomaly Chart
            const ctxTemp = document.getElementById('tempChart').getContext('2d');
            new Chart(ctxTemp, {
                type: 'line',
                data: {
                    labels: ['1880', '1900', '1920', '1940', '1960', '1980', '2000', '2020'],
                    datasets: [{
                        label: 'Temperature anomaly (°C)',
                        data: [-0.2, -0.1, 0.0, 0.1, 0.2, 0.4, 0.6, 0.9],
                        borderColor: '#ff8c00',
                        backgroundColor: 'rgba(255, 140, 0, 0.1)',
                        tension: 0.1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });

            // Sea Level Rise Chart
            const ctxSea = document.getElementById('seaLevelChart').getContext('2d');
            new Chart(ctxSea, {
                type: 'line',
                data: {
                    labels: ['1993', '1998', '2003', '2008', '2013', '2018', '2023'],
                    datasets: [{
                        label: 'Sea level rise (cm)',
                        data: [0, 2.5, 5.1, 7.3, 9.2, 11.5, 13.2],
                        borderColor: '#1e88e5',
                        backgroundColor: 'rgba(30, 136, 229, 0.1)',
                        tension: 0.1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });

            // Arctic Sea Ice Minimum Extent
            const ctxIce = document.getElementById('iceChart').getContext('2d');
            new Chart(ctxIce, {
                type: 'bar',
                data: {
                    labels: ['1980', '1990', '2000', '2010', '2020', '2023'],
                    datasets: [{
                        label: 'Ice extent (million km²)',
                        data: [7.8, 6.5, 5.9, 4.8, 4.0, 4.2],
                        backgroundColor: '#2e7d32',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        });
    </script>
</body>
</html>