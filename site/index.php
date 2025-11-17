<?php
    require 'dbconnect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Analytics Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>E-commerce Analytics Dashboard</h1>
            <p>Comprehensive insights into your business performance</p>
        </div>

        <div class="filter-section">
            <div class="filter-grid">
                <div class="filter-group">
                    <label for="dateFrom">From Date:</label>
                    <input type="date" id="dateFrom" name="dateFrom">
                </div>
                <div class="filter-group">
                    <label for="dateTo">To Date:</label>
                    <input type="date" id="dateTo" name="dateTo">
                </div>
                <div class="filter-group">
                    <label for="categoryFilter">Category:</label>
                    <select id="categoryFilter" name="category">
                        <option value="default">All Categories</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="statusFilter">Order Status:</label>
                    <select id="statusFilter" name="status">
                        <option value="default">All Statuses</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Pending">Pending</option>
                        <option value="Cancelled">Cancelled</option>
                        <option value="Shipped">Shipped</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn" onclick="applyFilters()" name="applyBtn">Apply Filters</button>
                </div>
            </div>
        </div>

        <div class="loading" id="loadingSpinner">
            <div class="spinner"></div>
            <p>Loading analytics data...</p>
        </div>

        <div class="error-message" id="errorMessage"></div>

        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="stat-number" id="totalRevenue">₹0</div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalOrders">0</div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="avgOrderValue">₹0</div>
                <div class="stat-label">Avg Order Value</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalCustomers">0</div>
                <div class="stat-label">Total Customers</div>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-container">
                <h3 class="chart-title">Monthly Revenue Trend</h3>
                <canvas id="revenueChart"></canvas>
            </div>
            <div class="chart-container">
                <h3 class="chart-title">Category Sales Distribution</h3>
                <canvas id="categoryChart"></canvas>
            </div>
            <div class="chart-container">
                <h3 class="chart-title">Order Status Distribution</h3>
                <canvas id="statusChart"></canvas>
            </div>
            <div class="chart-container">
                <h3 class="chart-title">Payment Method Popularity</h3>
                <canvas id="paymentChart"></canvas>
            </div>
        </div>

        <div class="data-table">
            <h3 class="table-title">Top Selling Products</h3>
            <table id="productsTable">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Total Sold</th>
                        <th>Revenue</th>
                        <th>Avg Rating</th>
                    </tr>
                </thead>
                <tbody id="productsTableBody">
                </tbody>
            </table>
        </div>

        <div class="data-table">
            <h3 class="table-title">Top Customers</h3>
            <table id="customersTable">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Total Spent</th>
                        <th>Order Count</th>
                        <th>Join Date</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody">
                </tbody>
            </table>
        </div>
    </div>
    <script type="text/javascript" src="script.js"></script>
</body>
</html>