<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1">
    <title>BatStateU Cart | Dashboard</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/staff/newstaff.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .main-content {
            margin-top: 70px;
            padding: 1.5rem;
            background: #ffffffff;
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
        }

        .content {
            background: #ffffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        .border-start-thick {
            border-left-width: 5px !important;
        }

        .icon-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .charts-wrapper {
            width: 100%;
            padding: 15px;
            box-sizing: border-box;
        }

        .chart-container {
            flex: 1 1 400px;       /* allow charts to grow/shrink, min width 400px */
            max-width: 600px;      /* optional: prevent them from getting too wide */
            height: 300px;         /* fixed height */
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .chart-container h5 {
            margin: 20px 0 0 0;    /* remove top margin, small bottom margin */
            text-align: center;
            font-weight: 600;
            line-height: 1.2;
        }

        .chart-container canvas {
            width: 100% !important;
            height: 100% !important;
            display: block;
        }

        .top-charts {
            flex-wrap: wrap;
        }

        .bottom-chart {
            flex-wrap: nowrap;
        }
    </style>

</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <header>
        <div class="menu-toggle">
            <label for="sidebar-toggle">
                <i class="bi bi-list"></i>
            </label>
        </div>

        <div class="header-icons">
            <i class="bi bi-search"></i>
            <i class="bi bi-bookmark"></i>
            <i class="bi bi-envelope"></i>
        </div>
    </header>

    <main class="main-content">
        <div class="page-header d-flex align-items-center">
            <h2 class="mb-0">Dashboard</h2>

            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                </button>
                <button class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                </button>
                <div class="vr mx-2"></div>
                <!-- <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="bi bi-plus-lg"></i><span> Add Category</span>
                </button> -->
            </div>
        </div>

        <!-- KPI -->
        <div class="container-fluid py-3">
            <div class="row g-3">

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-primary border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-primary text-white me-3">
                                    <i class="bi bi-currency-dollar fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Sales Today</h5>
                                    <h3 class="fw-bold">₱3,300.00</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-success border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-success text-white me-3">
                                    <i class="bi bi-cart-check fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Orders Today</h5>
                                    <h3 class="fw-bold">27</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-danger border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-danger text-white me-3">
                                    <i class="bi bi-x-circle fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Cancelled Orders</h5>
                                    <h3 class="fw-bold">1</h3>
                                    <small class="text-danger"><i class="bi bi-arrow-down me-1"></i>Monitor</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-secondary border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-secondary text-white me-3">
                                    <i class="bi bi-hourglass-split fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Pending Orders</h5>
                                    <h3 class="fw-bold">30</h3>
                                    <small class="text-warning"><i class="bi bi-arrow-right me-1"></i>Action needed</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-warning border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-warning text-dark me-3">
                                    <i class="bi bi-people fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Total Customers</h5>
                                    <h3 class="fw-bold">120</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-info border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-info text-white me-3">
                                    <i class="bi bi-calendar-week fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Weekly Revenue</h5>
                                    <h3 class="fw-bold">₱23,900.00</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="card shadow-sm border-0 rounded-start border-start border-primary border-start-thick">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-circle bg-info text-white me-3">
                                    <i class="bi bi-bar-chart-line fs-3"></i>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Monthly Revenue</h5>
                                    <h3 class="fw-bold">₱111,980.00</h3>
                                    <small class="text-success"><i class="bi bi-arrow-up me-1"></i>Updated</small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="charts-wrapper mt-4">
                    <!-- Top Row -->
                    <div class="top-charts d-flex flex-wrap justify-content-center gap-3 mb-4">
                        <div class="chart-container">
                            <h5 class="text-center">Top Selling Products</h5>
                            <canvas id="myChart"></canvas>
                        </div>
                        <div class="chart-container">
                            <h5 class="text-center">Total Sales per Category</h5>
                            <canvas id="PieChart"></canvas>
                        </div>
                    </div>

                    <!-- Bottom Row -->
                    <div class="bottom-chart d-flex justify-content-center">
                        <div class="chart-container">
                            <h5 class="text-center">Weekly Total Sales per Category</h5>
                            <canvas id="LineChart"></canvas>
                        </div>
                    </div>
                </div>
        </div>
        </div>

    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // Fetch data from your PHP endpoint
            fetch('script.php')
                .then(response => response.json())
                .then(data => {

                    // 1. Top Selling Products (Bar Chart)
                    const topProductsLabels = data.top_products.labels;
                    const topProductsData = data.top_products.data;

                    new Chart(document.getElementById('myChart'), {
                        type: 'bar',
                        data: {
                            labels: topProductsLabels,
                            datasets: [{
                                label: 'Top Selling Products',
                                data: topProductsData,
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.2)',
                                    'rgba(255, 159, 64, 0.2)',
                                    'rgba(255, 205, 86, 0.2)',
                                    'rgba(75, 192, 192, 0.2)',
                                    'rgba(54, 162, 235, 0.2)'
                                ],
                                borderColor: [
                                    'rgb(255, 99, 132)',
                                    'rgb(255, 159, 64)',
                                    'rgb(255, 205, 86)',
                                    'rgb(75, 192, 192)',
                                    'rgb(54, 162, 235)'
                                ],
                                borderWidth: 1
                            }]
                        },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false, 
                                layout: {
                                    padding: 20 
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            padding: 15  // space between legend and chart
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                },
                            }
                        });

                    // 2. Sales by Category (Pie Chart)
                    const categoryLabels = data.sales_per_category.labels;
                    const categoryData = data.sales_per_category.data;

                    new Chart(document.getElementById('PieChart'), {
                        type: 'pie',
                        data: {
                            labels: categoryLabels,
                            datasets: [{
                                label: 'Sales by Category',
                                data: categoryData,
                                backgroundColor: [
                                    'rgb(255, 99, 132)',
                                    'rgb(54, 162, 235)',
                                    'rgb(255, 205, 86)',
                                    'rgb(75, 192, 192)',
                                    'rgb(153, 102, 255)'
                                ],
                                hoverOffset: 4
                            }]
                        },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false, // keep container size
                                layout: {
                                    padding: 20 // prevents axes from going outside
                                },    
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            padding: 15  // space between legend and chart
                                        }
                                    }
                                },
                            }
                        });

                    // 3. Weekly Sales (Line Chart)
                    const weeklyLabels = data.weekly_sales.labels;
                    const weeklyData = data.weekly_sales.data;

                    new Chart(document.getElementById('LineChart'), {
                        type: 'line',
                        data: {
                            labels: weeklyLabels,
                            datasets: [{
                                label: 'Weekly Sales',
                                data: weeklyData,
                                fill: false,
                                borderColor: 'rgb(75, 192, 192)',
                                tension: 0.1
                            }]
                        },
                             options: {
                                responsive: true,
                                maintainAspectRatio: false, // keep container size
                                layout: {
                                    padding: 20 // prevents axes from going outside
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            padding: 15  // space between legend and chart
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                },
                            }
                        });

                })
                .catch(error => console.error('Error fetching chart data:', error));

        });
    </script>

    <label for="sidebar-toggle" class="overlay"></label>

</body>
</html>

