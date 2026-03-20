/**
 * Charts.js - Reusable Chart.js configurations and utilities
 * 
 * This file provides reusable chart creation functions with consistent
 * styling, colors, and interactive features for the Reports & Analytics system.
 */

// Color schemes for charts
const chartColors = {
    primary: '#3B82F6',      // Blue
    success: '#10B981',      // Green
    warning: '#F59E0B',      // Orange
    danger: '#EF4444',       // Red
    purple: '#8B5CF6',       // Purple
    pink: '#EC4899',         // Pink
    cyan: '#06B6D4',         // Cyan
    lime: '#84CC16',         // Lime
    indigo: '#6366F1',       // Indigo
    teal: '#14B8A6',         // Teal
};

// Color palette for multi-series charts
const colorPalette = [
    chartColors.primary,
    chartColors.success,
    chartColors.warning,
    chartColors.danger,
    chartColors.purple,
    chartColors.pink,
    chartColors.cyan,
    chartColors.lime,
    chartColors.indigo,
    chartColors.teal,
];

/**
 * Default chart options
 */
const defaultChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    interaction: {
        mode: 'index',
        intersect: false,
    },
    plugins: {
        legend: {
            display: true,
            position: 'top',
            labels: {
                usePointStyle: true,
                padding: 15,
                font: {
                    size: 12,
                    family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                },
            },
        },
        tooltip: {
            enabled: true,
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            titleColor: '#fff',
            bodyColor: '#fff',
            borderColor: 'rgba(255, 255, 255, 0.2)',
            borderWidth: 1,
            padding: 12,
            displayColors: true,
            callbacks: {},
        },
    },
};

/**
 * Format currency for Indian Rupees
 */
function formatCurrency(value) {
    return '₹' + parseFloat(value).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

/**
 * Format number with Indian number system
 */
function formatNumber(value) {
    return parseFloat(value).toLocaleString('en-IN');
}

/**
 * Create a line chart for time-series data
 * 
 * @param {CanvasRenderingContext2D} ctx - Canvas context
 * @param {Object} data - Chart data object with labels and datasets
 * @param {Object} options - Additional options
 * @returns {Chart} Chart instance
 */
function createLineChart(ctx, data, options = {}) {
    const chartOptions = {
        ...defaultChartOptions,
        plugins: {
            ...defaultChartOptions.plugins,
            legend: {
                ...defaultChartOptions.plugins.legend,
                display: options.showLegend !== false,
            },
            tooltip: {
                ...defaultChartOptions.plugins.tooltip,
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (options.tooltipPrefix) {
                            label += options.tooltipPrefix;
                        }
                        label += formatNumber(context.parsed.y);
                        if (options.tooltipSuffix) {
                            label += options.tooltipSuffix;
                        }
                        return label;
                    }
                }
            },
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                },
                ticks: {
                    callback: function(value) {
                        if (options.yAxisPrefix) {
                            return options.yAxisPrefix + formatNumber(value);
                        }
                        return formatNumber(value);
                    },
                    font: {
                        size: 11,
                    },
                },
                title: {
                    display: !!options.yAxisLabel,
                    text: options.yAxisLabel || '',
                    font: {
                        size: 12,
                        weight: 'bold',
                    },
                },
            },
            x: {
                grid: {
                    display: false,
                },
                ticks: {
                    font: {
                        size: 11,
                    },
                },
                title: {
                    display: !!options.xAxisLabel,
                    text: options.xAxisLabel || '',
                    font: {
                        size: 12,
                        weight: 'bold',
                    },
                },
            },
        },
    };

    return new Chart(ctx, {
        type: 'line',
        data: data,
        options: chartOptions,
    });
}

/**
 * Create a bar chart for comparative data
 * 
 * @param {CanvasRenderingContext2D} ctx - Canvas context
 * @param {Object} data - Chart data object with labels and datasets
 * @param {Object} options - Additional options
 * @returns {Chart} Chart instance
 */
function createBarChart(ctx, data, options = {}) {
    const chartOptions = {
        ...defaultChartOptions,
        indexAxis: options.indexAxis || 'x', // 'x' for vertical, 'y' for horizontal
        plugins: {
            ...defaultChartOptions.plugins,
            legend: {
                ...defaultChartOptions.plugins.legend,
                display: options.showLegend !== false,
            },
            tooltip: {
                ...defaultChartOptions.plugins.tooltip,
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (options.tooltipPrefix) {
                            label += options.tooltipPrefix;
                        }
                        const value = options.indexAxis === 'y' ? context.parsed.x : context.parsed.y;
                        label += formatNumber(value);
                        if (options.tooltipSuffix) {
                            label += options.tooltipSuffix;
                        }
                        return label;
                    }
                }
            },
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                },
                ticks: {
                    callback: function(value) {
                        if (options.indexAxis === 'y') {
                            return value;
                        }
                        if (options.yAxisPrefix) {
                            return options.yAxisPrefix + formatNumber(value);
                        }
                        return formatNumber(value);
                    },
                    font: {
                        size: 11,
                    },
                },
                title: {
                    display: !!options.yAxisLabel,
                    text: options.yAxisLabel || '',
                    font: {
                        size: 12,
                        weight: 'bold',
                    },
                },
            },
            x: {
                beginAtZero: options.indexAxis === 'y',
                grid: {
                    display: options.indexAxis === 'y',
                    color: 'rgba(0, 0, 0, 0.05)',
                },
                ticks: {
                    callback: function(value) {
                        if (options.indexAxis === 'y') {
                            if (options.xAxisPrefix) {
                                return options.xAxisPrefix + formatNumber(value);
                            }
                            return formatNumber(value);
                        }
                        return value;
                    },
                    font: {
                        size: 11,
                    },
                },
                title: {
                    display: !!options.xAxisLabel,
                    text: options.xAxisLabel || '',
                    font: {
                        size: 12,
                        weight: 'bold',
                    },
                },
            },
        },
    };

    return new Chart(ctx, {
        type: 'bar',
        data: data,
        options: chartOptions,
    });
}

/**
 * Create a pie chart for distribution data
 * 
 * @param {CanvasRenderingContext2D} ctx - Canvas context
 * @param {Object} data - Chart data object with labels and datasets
 * @param {Object} options - Additional options
 * @returns {Chart} Chart instance
 */
function createPieChart(ctx, data, options = {}) {
    const chartOptions = {
        ...defaultChartOptions,
        plugins: {
            ...defaultChartOptions.plugins,
            legend: {
                ...defaultChartOptions.plugins.legend,
                display: options.showLegend !== false,
                position: options.legendPosition || 'right',
            },
            tooltip: {
                ...defaultChartOptions.plugins.tooltip,
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        
                        let labelText = label + ': ';
                        if (options.tooltipPrefix) {
                            labelText += options.tooltipPrefix;
                        }
                        labelText += formatNumber(value);
                        if (options.tooltipSuffix) {
                            labelText += options.tooltipSuffix;
                        }
                        labelText += ' (' + percentage + '%)';
                        
                        return labelText;
                    }
                }
            },
        },
    };

    return new Chart(ctx, {
        type: 'pie',
        data: data,
        options: chartOptions,
    });
}

/**
 * Create a doughnut chart for distribution data
 * 
 * @param {CanvasRenderingContext2D} ctx - Canvas context
 * @param {Object} data - Chart data object with labels and datasets
 * @param {Object} options - Additional options
 * @returns {Chart} Chart instance
 */
function createDoughnutChart(ctx, data, options = {}) {
    const chartOptions = {
        ...defaultChartOptions,
        plugins: {
            ...defaultChartOptions.plugins,
            legend: {
                ...defaultChartOptions.plugins.legend,
                display: options.showLegend !== false,
                position: options.legendPosition || 'right',
            },
            tooltip: {
                ...defaultChartOptions.plugins.tooltip,
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        
                        let labelText = label + ': ';
                        if (options.tooltipPrefix) {
                            labelText += options.tooltipPrefix;
                        }
                        labelText += formatNumber(value);
                        if (options.tooltipSuffix) {
                            labelText += options.tooltipSuffix;
                        }
                        labelText += ' (' + percentage + '%)';
                        
                        return labelText;
                    }
                }
            },
        },
    };

    return new Chart(ctx, {
        type: 'doughnut',
        data: data,
        options: chartOptions,
    });
}

/**
 * Update chart data dynamically
 * 
 * @param {Chart} chart - Chart instance
 * @param {Object} newData - New data object
 */
function updateChartData(chart, newData) {
    chart.data.labels = newData.labels;
    chart.data.datasets.forEach((dataset, i) => {
        dataset.data = newData.datasets[i].data;
    });
    chart.update();
}

/**
 * Destroy chart instance safely
 * 
 * @param {Chart} chart - Chart instance
 */
function destroyChart(chart) {
    if (chart) {
        chart.destroy();
    }
}

/**
 * Add loading state to chart container
 * 
 * @param {string} containerId - Container element ID
 */
function showChartLoading(containerId) {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = '<div class="flex items-center justify-center h-full"><i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i></div>';
    }
}

/**
 * Remove loading state from chart container
 * 
 * @param {string} containerId - Container element ID
 * @param {string} canvasId - Canvas element ID
 */
function hideChartLoading(containerId, canvasId) {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = '<canvas id="' + canvasId + '"></canvas>';
    }
}

// Export functions for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        chartColors,
        colorPalette,
        formatCurrency,
        formatNumber,
        createLineChart,
        createBarChart,
        createPieChart,
        createDoughnutChart,
        updateChartData,
        destroyChart,
        showChartLoading,
        hideChartLoading,
    };
}
