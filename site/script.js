let revenueChart, categoryChart, statusChart, paymentChart;

document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
});

function initializeDashboard() {
    const today = new Date();
    const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));
    
    document.getElementById('dateTo').value = today.toISOString().split('T')[0];
    document.getElementById('dateFrom').value = thirtyDaysAgo.toISOString().split('T')[0];
    
    loadDashboardData();
    loadCategories();
}

function showLoading() {
    document.getElementById('loadingSpinner').style.display = 'block';
}

function hideLoading() {
    document.getElementById('loadingSpinner').style.display = 'none';
}

function showError(message) {
    const errorDiv = document.getElementById('errorMessage');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
    setTimeout(() => {
        errorDiv.style.display = 'none';
    }, 5000);
}

function loadCategories() {
    fetch("categories.php")
  .then(response => response.json())
  .then(data => {
    const select = document.getElementById("categoryFilter");
    data.forEach(category => {
      let option = document.createElement("option");
      option.value = category;
      option.textContent = category;
      select.appendChild(option);
    });
  })
  .catch(error => console.error("Error fetching categories:", error));
}

function loadDashboardData() {
    showLoading();
    
    // Simulate API calls with sample data
    setTimeout(() => {
        loadStatistics();
        loadCharts();
        loadCategoryChart();
        loadStatusChart();
        loadPaymentChart();
        loadTables();
        hideLoading();
    }, 1000);
}

function formatCurrency(amount) {
    if (amount >= 10000000) { // 1 Crore
        return "₹" + (amount / 10000000).toFixed(2) + " Cr";
    } else if (amount >= 100000) { // 1 Lakh
        return "₹" + (amount / 100000).toFixed(2) + " L";
    } else if (amount >= 1000) { // 1 Thousand
        return "₹" + (amount / 1000).toFixed(2) + " K";
    } else {
        return "₹" + amount.toLocaleString();
    }
}

function loadStatistics() {
    const dateFrom = document.getElementById("dateFrom").value;
    const dateTo   = document.getElementById("dateTo").value;
    const category = document.getElementById("categoryFilter").value;
    const status   = document.getElementById("statusFilter").value;

    const params = new URLSearchParams({ dateFrom, dateTo, category, status });

    fetch("statistics.php?" + params.toString())
        .then(res => res.json())
        .then(stats => {
            console.log("Fetched stats:", stats);

            document.getElementById("totalRevenue").textContent  = formatCurrency(stats.totalRevenue);
            document.getElementById("totalOrders").textContent   = stats.totalOrders.toLocaleString();
            document.getElementById("avgOrderValue").textContent = formatCurrency(stats.avgOrderValue);
            document.getElementById("totalCustomers").textContent = stats.totalCustomers.toLocaleString();
        })
        .catch(err => console.error("Error loading stats:", err));
}

function loadCharts() {
    const dateFrom = document.getElementById("dateFrom").value;
    const dateTo = document.getElementById("dateTo").value;
    const category = document.getElementById("categoryFilter").value;
    const status = document.getElementById("statusFilter").value;

    const params = new URLSearchParams({ dateFrom, dateTo, category, status });

    fetch("chartData.php?" + params.toString())
        .then(res => res.json())
        .then(chartData => {
            const ctx = document.getElementById('revenueChart').getContext('2d');

            // Destroy previous chart if it exists
            if (typeof revenueChart !== 'undefined' && revenueChart !== null) {
                revenueChart.destroy();
            }

            revenueChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Revenue',
                        data: chartData.data,
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString('en-IN');
                                }
                            }
                        }
                    }
                }
            });
        })
        .catch(err => console.error("Error loading chart data:", err));
}


// Category Chart
function loadCategoryChart() {
    const dateFrom = document.getElementById("dateFrom").value;
    const dateTo   = document.getElementById("dateTo").value;
    const status   = document.getElementById("statusFilter").value;

    const params = new URLSearchParams({ dateFrom, dateTo, status });

    fetch("categoryData.php?" + params.toString())
        .then(res => res.json())
        .then(chartData => {
            const ctx = document.getElementById('categoryChart').getContext('2d');

            if (typeof categoryChart !== 'undefined' && categoryChart !== null) {
                categoryChart.destroy();
            }

            categoryChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        data: chartData.data,
                        backgroundColor: [
                            '#3498db',
                            '#e74c3c',
                            '#2ecc71',
                            '#f39c12',
                            '#9b59b6',
                            '#1abc9c',
                            '#34495e'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        })
        .catch(err => console.error("Error loading category chart:", err));
}

function loadStatusChart() {
    const dateFrom = document.getElementById("dateFrom").value;
    const dateTo   = document.getElementById("dateTo").value;
    const category = document.getElementById("categoryFilter").value;

    const params = new URLSearchParams({ dateFrom, dateTo, category });

    fetch("statusData.php?" + params.toString())
        .then(res => res.json())
        .then(chartData => {
            const ctx = document.getElementById('statusChart').getContext('2d');

            if (typeof statusChart !== 'undefined' && statusChart !== null) {
                statusChart.destroy();
            }

            statusChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Orders',
                        data: chartData.data,
                        backgroundColor: chartData.labels.map(status => {
                            switch(status) {
                                case 'Delivered': return '#2ecc71';
                                case 'Pending':   return '#f39c12';
                                case 'Cancelled': return '#e74c3c';
                                case 'Shipped':   return '#3498db';
                                default:          return '#95a5a6';
                            }
                        })
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        })
        .catch(err => console.error("Error loading status chart:", err));
}

function loadPaymentChart() {
    const dateFrom = document.getElementById("dateFrom").value;
    const dateTo   = document.getElementById("dateTo").value;

    const params = new URLSearchParams({ dateFrom, dateTo });

    fetch("paymentData.php?" + params.toString())
        .then(res => res.json())
        .then(chartData => {
            const ctx = document.getElementById('paymentChart').getContext('2d');

            if (typeof paymentChart !== 'undefined' && paymentChart !== null) {
                paymentChart.destroy();
            }

            const colors = [
                '#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6', '#1abc9c', '#34495e'
            ];

            paymentChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        data: chartData.data,
                        backgroundColor: colors.slice(0, chartData.labels.length)
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        })
        .catch(err => console.error("Error loading payment chart:", err));
}


function formatCurrency(amount) {
    if (amount >= 10000000) { // 1 Crore
        return "₹" + (amount / 10000000).toFixed(2) + " Cr";
    } else if (amount >= 100000) { // 1 Lakh
        return "₹" + (amount / 100000).toFixed(2) + " L";
    } else if (amount >= 1000) { // 1 Thousand
        return "₹" + (amount / 1000).toFixed(2) + " K";
    } else {
        return "₹" + amount.toLocaleString();
    }
}

function loadTables() {
    const dateFrom = document.getElementById("dateFrom").value;
    const dateTo = document.getElementById("dateTo").value;
    const category = document.getElementById("categoryFilter").value;

    const params = new URLSearchParams({ dateFrom, dateTo, category });

    // Products Table
    fetch("productsData.php?" + params.toString())
        .then(res => res.json())
        .then(products => {
            const tbody = document.getElementById('productsTableBody');
            tbody.innerHTML = '';
            products.forEach(product => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${product.name}</td>
                    <td>${product.sold}</td>
                    <td>${formatCurrency(product.revenue)}</td>
                    <td>⭐ ${product.rating}</td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(err => console.error("Error loading products table:", err));

    // Customers Table
    fetch("customersData.php?" + params.toString())
        .then(res => res.json())
        .then(customers => {
            const tbody = document.getElementById('customersTableBody');
            tbody.innerHTML = '';
            customers.forEach(customer => {
                const row = document.createElement('tr');
                const joinDate = new Date(customer.joinDate).toLocaleDateString('en-GB'); // dd/mm/yyyy
                row.innerHTML = `
                    <td>${customer.name}</td>
                    <td>${formatCurrency(customer.spent)}</td>
                    <td>${customer.orders}</td>
                    <td>${joinDate}</td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(err => console.error("Error loading customers table:", err));
}

function applyFilters() {
    loadDashboardData(); // reloads stats (and charts/tables if you implement)
}

setInterval(() => {
    // Update a random statistic
    const stats = ['totalRevenue', 'totalOrders', 'avgOrderValue', 'totalCustomers'];
    const randomStat = stats[Math.floor(Math.random() * stats.length)];
    const element = document.getElementById(randomStat);
    
    // Add a subtle animation
    element.style.transform = 'scale(1.1)';
    element.style.color = '#e74c3c';
    
    setTimeout(() => {
        element.style.transform = 'scale(1)';
        element.style.color = '#3498db';
    }, 300);
}, 10000);
