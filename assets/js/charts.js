// Charts JavaScript using Chart.js

// Global chart instances
const chartInstances = {};

// Initialize all charts on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing charts...');
    
    // Check which charts exist on the page
    if (document.getElementById('bpPredictionChart')) {
        initBPPredictionChart();
    }
    
    if (document.getElementById('weightPredictionChart')) {
        initWeightPredictionChart();
    }
    
    if (document.getElementById('heartRateChart')) {
        initHeartRateChart();
    }
    
    if (document.getElementById('sugarChart')) {
        initBloodSugarChart();
    }
    
    if (document.getElementById('patientProgressChart')) {
        initPatientProgressChart();
    }
    
    if (document.getElementById('appointmentStatsChart')) {
        initAppointmentStatsChart();
    }
    
    if (document.getElementById('departmentStatsChart')) {
        initDepartmentStatsChart();
    }
    
    if (document.getElementById('monthlyTrendsChart')) {
        initMonthlyTrendsChart();
    }
    
    console.log('Charts initialized:', Object.keys(chartInstances));
});

// ============================================
// ADVANCED ANALYTICS CHARTS
// ============================================

// Blood Pressure Prediction Chart
function initBPPredictionChart() {
    const canvas = document.getElementById('bpPredictionChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    // Get data from PHP variables (these should be set in your PHP code)
    const labels = typeof bpLabels !== 'undefined' ? bpLabels : [];
    const actualData = typeof bpActual !== 'undefined' ? bpActual : [];
    const predictedData = typeof bpPredicted !== 'undefined' ? bpPredicted : [];
    
    chartInstances.bpPrediction = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Actual BP (mmHg)',
                    data: actualData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                },
                {
                    label: 'Predicted BP (mmHg)',
                    data: predictedData,
                    borderColor: '#ef4444',
                    borderDash: [5, 5],
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 8,
                    pointStyle: 'circle',
                    pointBackgroundColor: '#ef4444',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.raw !== null && context.raw !== undefined) {
                                label += context.raw + ' mmHg';
                            }
                            return label;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Blood Pressure Trends with Prediction',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: 'Blood Pressure (mmHg)'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Weight Prediction Chart
function initWeightPredictionChart() {
    const canvas = document.getElementById('weightPredictionChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    const labels = typeof weightLabels !== 'undefined' ? weightLabels : [];
    const actualData = typeof weightActual !== 'undefined' ? weightActual : [];
    const predictedData = typeof weightPredicted !== 'undefined' ? weightPredicted : [];
    
    chartInstances.weightPrediction = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Actual Weight (kg)',
                    data: actualData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                },
                {
                    label: 'Predicted Weight (kg)',
                    data: predictedData,
                    borderColor: '#ef4444',
                    borderDash: [5, 5],
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    pointRadius: 8,
                    pointStyle: 'circle',
                    pointBackgroundColor: '#ef4444',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.raw !== null && context.raw !== undefined) {
                                label += context.raw + ' kg';
                            }
                            return label;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Weight Trends with Prediction',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: 'Weight (kg)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    }
                }
            }
        }
    });
}

// Heart Rate Chart
function initHeartRateChart() {
    const canvas = document.getElementById('heartRateChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    const labels = typeof hrLabels !== 'undefined' ? hrLabels : [];
    const values = typeof hrValues !== 'undefined' ? hrValues : [];
    
    chartInstances.heartRate = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Heart Rate (bpm)',
                data: values,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#ef4444',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Heart Rate: ' + context.raw + ' bpm';
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Heart Rate Variability',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: 'Heart Rate (bpm)'
                    },
                    min: 40,
                    max: 120
                }
            }
        }
    });
}

// Blood Sugar Chart
function initBloodSugarChart() {
    const canvas = document.getElementById('sugarChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    const labels = typeof sugarLabels !== 'undefined' ? sugarLabels : [];
    const values = typeof sugarValues !== 'undefined' ? sugarValues : [];
    
    chartInstances.bloodSugar = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Blood Sugar (mg/dL)',
                data: values,
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#f59e0b',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Blood Sugar: ' + context.raw + ' mg/dL';
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Blood Sugar Trends',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: 'Blood Sugar (mg/dL)'
                    }
                }
            }
        }
    });
}

// ============================================
// DASHBOARD CHARTS
// ============================================

// Patient Progress Chart (for dashboard)
function initPatientProgressChart() {
    const canvas = document.getElementById('patientProgressChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    // Get data from data attributes
    let labels = [];
    let bpData = [];
    let hrData = [];
    let weightData = [];
    
    try {
        labels = canvas.dataset.labels ? JSON.parse(canvas.dataset.labels) : [];
        bpData = canvas.dataset.bp ? JSON.parse(canvas.dataset.bp) : [];
        hrData = canvas.dataset.hr ? JSON.parse(canvas.dataset.hr) : [];
        weightData = canvas.dataset.weight ? JSON.parse(canvas.dataset.weight) : [];
    } catch (e) {
        console.error('Error parsing chart data:', e);
    }
    
    chartInstances.patientProgress = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Blood Pressure (Systolic)',
                    data: bpData,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    pointBackgroundColor: '#e74c3c',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    yAxisID: 'y'
                },
                {
                    label: 'Heart Rate',
                    data: hrData,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    pointBackgroundColor: '#3498db',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    yAxisID: 'y'
                },
                {
                    label: 'Weight',
                    data: weightData,
                    borderColor: '#27ae60',
                    backgroundColor: 'rgba(39, 174, 96, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    pointBackgroundColor: '#27ae60',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Patient Health Progress Over Time',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Blood Pressure / Heart Rate'
                    },
                    min: 0,
                    max: 200,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Weight (kg)'
                    },
                    min: 0,
                    max: 150,
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
}

// Appointment Statistics Chart
function initAppointmentStatsChart() {
    const canvas = document.getElementById('appointmentStatsChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    let labels = [];
    let data = [];
    
    try {
        labels = canvas.dataset.labels ? JSON.parse(canvas.dataset.labels) : [];
        data = canvas.dataset.data ? JSON.parse(canvas.dataset.data) : [];
    } catch (e) {
        console.error('Error parsing appointment stats:', e);
    }
    
    chartInstances.appointmentStats = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Number of Appointments',
                data: data,
                backgroundColor: [
                    '#3498db',
                    '#2ecc71',
                    '#f39c12',
                    '#e74c3c',
                    '#9b59b6',
                    '#1abc9c'
                ],
                borderColor: '#2c3e50',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Appointment Distribution by Status',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                },
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.raw + ' appointments';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Appointments'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Department Statistics Chart
function initDepartmentStatsChart() {
    const canvas = document.getElementById('departmentStatsChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    let labels = [];
    let doctorData = [];
    let patientData = [];
    
    try {
        labels = canvas.dataset.labels ? JSON.parse(canvas.dataset.labels) : [];
        doctorData = canvas.dataset.doctors ? JSON.parse(canvas.dataset.doctors) : [];
        patientData = canvas.dataset.patients ? JSON.parse(canvas.dataset.patients) : [];
    } catch (e) {
        console.error('Error parsing department stats:', e);
    }
    
    chartInstances.departmentStats = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Number of Doctors',
                    data: doctorData,
                    backgroundColor: '#3498db',
                    borderRadius: 6,
                    barPercentage: 0.6
                },
                {
                    label: 'Number of Patients',
                    data: patientData,
                    backgroundColor: '#2ecc71',
                    borderRadius: 6,
                    barPercentage: 0.6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Department Statistics',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Count'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Monthly Trends Chart
function initMonthlyTrendsChart() {
    const canvas = document.getElementById('monthlyTrendsChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    let labels = [];
    let appointments = [];
    let patients = [];
    
    try {
        labels = canvas.dataset.labels ? JSON.parse(canvas.dataset.labels) : [];
        appointments = canvas.dataset.appointments ? JSON.parse(canvas.dataset.appointments) : [];
        patients = canvas.dataset.patients ? JSON.parse(canvas.dataset.patients) : [];
    } catch (e) {
        console.error('Error parsing monthly trends:', e);
    }
    
    chartInstances.monthlyTrends = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Appointments',
                    data: appointments,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#e74c3c',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                },
                {
                    label: 'New Patients',
                    data: patients,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#3498db',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Monthly Trends',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Count'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// ============================================
// UTILITY FUNCTIONS
// ============================================

// Update chart data
function updateChart(chartName, newLabels, newData) {
    if (chartInstances[chartName]) {
        chartInstances[chartName].data.labels = newLabels;
        chartInstances[chartName].data.datasets.forEach((dataset, index) => {
            if (newData[index]) {
                dataset.data = newData[index];
            }
        });
        chartInstances[chartName].update();
    } else {
        console.warn('Chart instance not found:', chartName);
    }
}

// Add new data point
function addChartData(chartName, label, dataPoints) {
    if (chartInstances[chartName]) {
        chartInstances[chartName].data.labels.push(label);
        chartInstances[chartName].data.datasets.forEach((dataset, index) => {
            if (dataPoints[index] !== undefined) {
                dataset.data.push(dataPoints[index]);
            }
        });
        chartInstances[chartName].update();
    }
}

// Remove last data point
function removeLastChartData(chartName) {
    if (chartInstances[chartName]) {
        chartInstances[chartName].data.labels.pop();
        chartInstances[chartName].data.datasets.forEach(dataset => {
            dataset.data.pop();
        });
        chartInstances[chartName].update();
    }
}

// Export chart as image
function exportChartAsImage(chartId, filename) {
    const canvas = document.getElementById(chartId);
    if (canvas) {
        const link = document.createElement('a');
        link.download = filename || 'chart.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
}

// Export all charts as images
function exportAllCharts() {
    const charts = document.querySelectorAll('canvas');
    charts.forEach((canvas, index) => {
        if (canvas.id) {
            setTimeout(() => {
                exportChartAsImage(canvas.id, `chart-${index + 1}.png`);
            }, index * 500);
        }
    });
}

// ============================================
// SPECIALIZED CHART CREATORS
// ============================================

// Patient-specific vitals chart
function createPatientVitalsChart(containerId, vitalsData) {
    const canvas = document.getElementById(containerId);
    if (!canvas) return null;
    
    const ctx = canvas.getContext('2d');
    
    return new Chart(ctx, {
        type: 'line',
        data: {
            labels: vitalsData.dates || [],
            datasets: [
                {
                    label: 'Systolic BP',
                    data: vitalsData.systolic || [],
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: '#e74c3c'
                },
                {
                    label: 'Diastolic BP',
                    data: vitalsData.diastolic || [],
                    borderColor: '#f39c12',
                    backgroundColor: 'rgba(243, 156, 18, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: '#f39c12'
                },
                {
                    label: 'Heart Rate',
                    data: vitalsData.heartRate || [],
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: '#3498db',
                    yAxisID: 'y'
                },
                {
                    label: 'Weight',
                    data: vitalsData.weight || [],
                    borderColor: '#27ae60',
                    backgroundColor: 'rgba(39, 174, 96, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: '#27ae60',
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Patient Vitals History',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                },
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'BP / Heart Rate'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Weight (kg)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            }
        }
    });
}

// Pie chart for gender distribution
function createGenderChart(containerId, maleCount, femaleCount) {
    const canvas = document.getElementById(containerId);
    if (!canvas) return null;
    
    const ctx = canvas.getContext('2d');
    
    return new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [maleCount || 0, femaleCount || 0],
                backgroundColor: ['#3498db', '#e83e8c'],
                borderColor: '#2c3e50',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Patient Gender Distribution',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// Doughnut chart for appointment status
function createAppointmentStatusChart(containerId, pending, confirmed, completed, cancelled) {
    const canvas = document.getElementById(containerId);
    if (!canvas) return null;
    
    const ctx = canvas.getContext('2d');
    
    return new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            datasets: [{
                data: [
                    pending || 0, 
                    confirmed || 0, 
                    completed || 0, 
                    cancelled || 0
                ],
                backgroundColor: ['#f39c12', '#3498db', '#2ecc71', '#e74c3c'],
                borderColor: '#2c3e50',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Appointment Status Distribution',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                },
                legend: {
                    position: 'bottom'
                }
            },
            cutout: '60%'
        }
    });
}

// Initialize charts when page is fully loaded
window.addEventListener('load', function() {
    console.log('Page fully loaded, checking charts...');
    // Double-check charts are initialized
    if (Object.keys(chartInstances).length === 0) {
        console.log('No charts initialized, trying again...');
        document.dispatchEvent(new Event('DOMContentLoaded'));
    }
});