/**
 * Reports.js - Frontend interactions for Reports & Analytics
 * 
 * This file handles interactive features for the reports system including
 * date range pickers, filter forms, export buttons, and chart refresh.
 */

document.addEventListener('DOMContentLoaded', function() {
    
    /**
     * Initialize date range picker if available
     */
    function initializeDateRangePicker() {
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => {
            // Set max date to today
            input.max = new Date().toISOString().split('T')[0];
        });
    }

    /**
     * Handle filter form submission with AJAX
     */
    function initializeFilterForm() {
        const filterForm = document.getElementById('filter-form');
        if (!filterForm) return;

        filterForm.addEventListener('submit', function(e) {
            // Allow normal form submission for now
            // Can be enhanced with AJAX later if needed
        });
    }

    /**
     * Handle export button clicks
     */
    function initializeExportButtons() {
        const exportButtons = document.querySelectorAll('[data-export-format]');
        
        exportButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const format = this.getAttribute('data-export-format');
                const exportUrl = this.getAttribute('data-export-url');
                
                if (!exportUrl) {
                    console.error('Export URL not specified');
                    return;
                }

                // Show loading state
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Exporting...';
                this.disabled = true;

                // Get current filter values
                const filterForm = document.getElementById('filter-form');
                let queryParams = '';
                
                if (filterForm) {
                    const formData = new FormData(filterForm);
                    const params = new URLSearchParams(formData);
                    queryParams = '?' + params.toString();
                }

                // Trigger download
                const downloadUrl = exportUrl.replace('{format}', format) + queryParams;
                window.location.href = downloadUrl;

                // Reset button after delay
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 2000);
            });
        });
    }

    /**
     * Handle chart refresh functionality
     */
    function initializeChartRefresh() {
        const refreshButtons = document.querySelectorAll('[data-chart-refresh]');
        
        refreshButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const chartId = this.getAttribute('data-chart-refresh');
                const dataUrl = this.getAttribute('data-url');
                
                if (!dataUrl) {
                    console.error('Data URL not specified');
                    return;
                }

                // Show loading state
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;

                // Fetch new data
                fetch(dataUrl)
                    .then(response => response.json())
                    .then(data => {
                        // Update chart if it exists
                        if (window.dashboardCharts && window.dashboardCharts[chartId]) {
                            updateChartData(window.dashboardCharts[chartId], data);
                        }
                        
                        // Reset button
                        this.innerHTML = originalText;
                        this.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error refreshing chart:', error);
                        this.innerHTML = originalText;
                        this.disabled = false;
                    });
            });
        });
    }

    /**
     * Add loading indicators
     */
    function showLoadingIndicator(element) {
        if (!element) return;
        
        const loader = document.createElement('div');
        loader.className = 'loading-overlay';
        loader.innerHTML = '<div class="spinner"><i class="fas fa-spinner fa-spin fa-3x text-blue-500"></i></div>';
        element.style.position = 'relative';
        element.appendChild(loader);
    }

    function hideLoadingIndicator(element) {
        if (!element) return;
        
        const loader = element.querySelector('.loading-overlay');
        if (loader) {
            loader.remove();
        }
    }

    /**
     * Handle period selector changes
     */
    function initializePeriodSelector() {
        const periodSelectors = document.querySelectorAll('[data-period-selector]');
        
        periodSelectors.forEach(selector => {
            selector.addEventListener('change', function() {
                const baseUrl = this.getAttribute('data-url') || window.location.pathname;
                const period = this.value;
                window.location.href = baseUrl + '?period=' + period;
            });
        });
    }

    /**
     * Initialize search functionality
     */
    function initializeSearch() {
        const searchInput = document.getElementById('search-input');
        if (!searchInput) return;

        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            
            searchTimeout = setTimeout(() => {
                const searchTerm = this.value.toLowerCase();
                const tableRows = document.querySelectorAll('tbody tr');
                
                tableRows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            }, 300);
        });
    }

    /**
     * Initialize tooltips
     */
    function initializeTooltips() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        
        tooltipElements.forEach(element => {
            element.addEventListener('mouseenter', function() {
                const tooltipText = this.getAttribute('data-tooltip');
                const tooltip = document.createElement('div');
                tooltip.className = 'custom-tooltip';
                tooltip.textContent = tooltipText;
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
                tooltip.style.left = (rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2)) + 'px';
            });
            
            element.addEventListener('mouseleave', function() {
                const tooltip = document.querySelector('.custom-tooltip');
                if (tooltip) {
                    tooltip.remove();
                }
            });
        });
    }

    /**
     * Format numbers in tables
     */
    function formatTableNumbers() {
        const numberCells = document.querySelectorAll('[data-format="number"]');
        
        numberCells.forEach(cell => {
            const value = parseFloat(cell.textContent);
            if (!isNaN(value)) {
                cell.textContent = value.toLocaleString('en-IN');
            }
        });

        const currencyCells = document.querySelectorAll('[data-format="currency"]');
        
        currencyCells.forEach(cell => {
            const value = parseFloat(cell.textContent);
            if (!isNaN(value)) {
                cell.textContent = '₹' + value.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
        });
    }

    /**
     * Initialize all report interactions
     */
    function initializeReports() {
        initializeDateRangePicker();
        initializeFilterForm();
        initializeExportButtons();
        initializeChartRefresh();
        initializePeriodSelector();
        initializeSearch();
        initializeTooltips();
        formatTableNumbers();
    }

    // Initialize on page load
    initializeReports();

    // Re-initialize after dynamic content loads
    document.addEventListener('contentLoaded', initializeReports);
});

/**
 * Utility function to get CSRF token
 */
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
}

/**
 * Utility function for AJAX requests
 */
function makeAjaxRequest(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
        },
    };

    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }

    return fetch(url, options)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        });
}
