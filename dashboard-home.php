<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mirai Hospital - Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            color: #2c3e50;
        }

        .dash-heading {
            margin-top: auto;
        }

        .dash-heading h2 {
            font-weight: 700;
            margin-bottom: 10px;
            color: #007bff;
        }

        .dash-heading p.subtitle {
            font-size: 1.1rem;
            color: #4a6572;
            margin-bottom: 30px;
        }

        /* Cards container */
        .cards-row {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }

        /* Individual card */
        .card {
            position: relative;
            flex: 1 1 300px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgb(0 0 0 / 0.1);
            padding: 24px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: box-shadow 0.3s ease;
            user-select: none;
            overflow: hidden;
        }

        /* Absolute icon (big and semi-transparent in corner) */
        .card::before {
            content: attr(data-icon);
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: -36px;
            right: -16px;
            font-size: 10rem;
            color: rgba(0, 123, 255, 0.06);
            pointer-events: none;
        }

        /* Card title */
        .card-title {
            font-weight: 700;
            font-size: 1.4rem;
            color: #007bff;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Card description */
        .card-desc {
            flex-grow: 1;
            font-size: 1rem;
            color: #4a6572;
            margin-bottom: 25px;
            line-height: 1.4;
        }

        /* Card button */
        .card-btn {
            align-self: flex-start;
            padding: 10px 22px;
            border: none;
            background: #007bff;
            color: #fff;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 12px rgb(13 59 102 / 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-btn:hover {
            background: #076edbff;
            box-shadow: 0 6px 18px rgb(20 74 138 / 0.5);
        }


        /* New Section - Hospital Overview */
        .overview-section {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 8px 25px rgb(0 0 0 / 0.08);
        }

        .overview-title {
            font-weight: 700;
            font-size: 1.7rem;
            margin-bottom: 25px;
            color: #007bff;
            text-align: center;
        }

        .overview-cards {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .overview-card {
            background: #ffffff;
            flex: 1 1 180px;
            max-width: 220px;
            border: 2px solid #007bff;
            border-radius: 10px;
            padding: 20px 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            user-select: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .overview-card:hover {
            transform: translateY(-0.3rem);
            background-color: #f0f8ff;
        }


        .overview-icon {
            font-size: 4rem;
            color: #007bff;
            pointer-events: none;
            line-height: 1;
            margin: 0;
            padding: 0;
            margin-bottom: 4px;
        }

        .overview-icon i {
            display: block;
            line-height: 1;
            margin: 0;
            padding: 0;
        }

        .overview-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: #007bff;
        }

        .overview-label {
            font-size: 1rem;
            color: #ffffffff;
            font-weight: 500;
            background-color: #007bff;
            border-radius: 16px;
            padding: 3px 6px;
        }

        .chart-section {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 8px 25px rgb(0 0 0 / 0.08);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .cards-row {
                flex-direction: column;
            }

            .overview-cards {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="dash-heading">
            <h2>Welcome to Mirai Hospital Dashboard</h2>
            <p class="subtitle">Manage your appointments and emergencies efficiently with real-time updates and insights.</p>
        </div>

        <div class="cards-row">
            <div class="card" data-icon=""> <!-- Font Awesome Unicode for fa-calendar-alt -->
                <div class="card-title">Appointment Requests</div>
                <div class="card-desc">
                    View and manage all appointment requests in one place to ensure smooth scheduling.
                </div>
                <button class="card-btn" data-target="appointment-request.php">
                    <i class="fas fa-arrow-right"></i> Check Appointments
                </button>
            </div>

            <div class="card" data-icon=""> <!-- Font Awesome Unicode for fa-ambulance -->
                <div class="card-title">Emergency Requests</div>
                <div class="card-desc">
                    Handle emergency requests swiftly and effectively with our dedicated tools and alerts.
                </div>
                <button class="card-btn" data-target="emergency-request.php">
                    <i class="fas fa-arrow-right"></i> Check Emergencies
                </button>
            </div>

        </div>

        <section class="overview-section" aria-label="Hospital Overview">
            <h3 class="overview-title">Hospital Overview</h3>
            <div class="overview-cards">
                <div class="overview-card" tabindex="0">
                    <div class="overview-icon"><i class="fas fa-user-injured"></i></div>
                    <div class="overview-number">12,540</div>
                    <div class="overview-label">Patients Served</div>
                </div>
                <div class="overview-card" tabindex="0">
                    <div class="overview-icon"><i class="fas fa-user-md"></i></div>
                    <div class="overview-number">75+</div>
                    <div class="overview-label">Doctors On Duty</div>
                </div>
                <div class="overview-card" tabindex="0">
                    <div class="overview-icon"><i class="fas fa-procedures"></i></div>
                    <div class="overview-number">24</div>
                    <div class="overview-label">Active Wards</div>
                </div>
                <div class="overview-card" tabindex="0">
                    <div class="overview-icon"><i class="fas fa-ambulance"></i></div>
                    <div class="overview-number">30</div>
                    <div class="overview-label">Emergency Vehicles</div>
                </div>
            </div>
        </section>
        <section class="chart-section" aria-label="Cases Overview" style="margin-top: 50px;">
            <h3 class="overview-title">Cases Overview</h3>
            <canvas id="casesChart" style="max-width: 100%; height: 350px;"></canvas>
        </section>

    </div>

    <script>
        // When buttons are clicked, call parent's loadPageFromHome function
        document.querySelectorAll('.card-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetPage = btn.getAttribute('data-target');
                if (window.parent && window.parent.loadPageFromHome) {
                    window.parent.loadPageFromHome(targetPage);
                }
            });
        });



        const ctx = document.getElementById('casesChart').getContext('2d');
        let casesChart;

        async function fetchCasesData() {
            try {
                const response = await fetch('get_cases_data.php');
                const data = await response.json();
                return data;
            } catch (error) {
                console.error('Error fetching cases data:', error);
                return null;
            }
        }

        function renderChart(data) {
            if (casesChart) {
                casesChart.destroy();
            }

            casesChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Pending', 'Solved'],
                    datasets: [{
                            label: 'Emergency Cases',
                            data: [data.emergency.pending, data.emergency.solved],
                            backgroundColor: 'rgba(255, 99, 132, 0.7)'
                        },
                        {
                            label: 'Appointment Cases',
                            data: [data.appointment.pending, data.appointment.solved],
                            backgroundColor: 'rgba(54, 162, 235, 0.7)'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Cases'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Case Status'
                            }
                        }
                    }
                }
            });
        }

        async function updateChart() {
            const data = await fetchCasesData();
            if (data) {
                renderChart(data);
            }
        }

        // Initial load
        updateChart();

        // Optional: refresh chart every 60 seconds for live data
        setInterval(updateChart, 60000);
    </script>
</body>

</html>