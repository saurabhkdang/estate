/**
 * Main JavaScript File
 * Property Bazzar Platform
 */

// Flash message auto-hide
document.addEventListener('DOMContentLoaded', function() {
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function(message) {
        setTimeout(function() {
            message.style.opacity = '0';
            setTimeout(function() {
                message.remove();
            }, 300);
        }, 5000);
    });
});

// AJAX Property Search and Filter
if (document.getElementById('filterForm')) {
    const filterForm = document.getElementById('filterForm');
    const propertiesContainer = document.getElementById('propertiesGrid');
    const paginationContainer = document.getElementById('paginationContainer');
    const resultsCount = document.getElementById('resultsCount');
    
    // Enable AJAX filtering if containers exist
    if (propertiesContainer && paginationContainer && resultsCount) {
        // Prevent default form submission
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadProperties(1);
        });
        
        // Auto-submit on filter change
        const filterInputs = filterForm.querySelectorAll('select, input');
        filterInputs.forEach(function(input) {
            input.addEventListener('change', function() {
                loadProperties(1);
            });
        });
        
        // Load properties via AJAX
        function loadProperties(page = 1) {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams(formData);
            params.set('page', page);
            
            // Show loading state
            propertiesContainer.innerHTML = '<div class="col-span-full text-center py-12"><div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div><p class="mt-4 text-gray-600">Loading properties...</p></div>';
            
            fetch('../api/search_properties.php?' + params.toString())
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderProperties(data.data.properties);
                        renderPagination(data.data.pagination, params);
                        updateResultsCount(data.data.pagination);
                    } else {
                        showError('Failed to load properties');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('An error occurred while loading properties');
                });
        }
        
        // Render properties grid
        function renderProperties(properties) {
            if (properties.length === 0) {
                propertiesContainer.innerHTML = `
                    <div class="col-span-full bg-white rounded-lg shadow-md p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No properties found</h3>
                        <p class="text-gray-500">Try adjusting your filters to see more results</p>
                    </div>
                `;
                return;
            }
            
            let html = '';
            properties.forEach(property => {
                const images = property.images ? property.images.split(',') : [];
                const firstImage = images.length > 0 ? images[0].trim() : '../assets/images/placeholder.jpg';
                
                html += `
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <div class="relative h-48 bg-gray-200">
                            <img src="${escapeHtml(firstImage)}" 
                                 alt="${escapeHtml(property.title)}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.src='../assets/images/placeholder.jpg'">
                            <div class="absolute top-2 right-2">
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded-full">
                                    ${escapeHtml(property.type.charAt(0).toUpperCase() + property.type.slice(1))}
                                </span>
                            </div>
                            <div class="absolute top-2 left-2">
                                <span class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded-full">
                                    ${escapeHtml(property.purpose.charAt(0).toUpperCase() + property.purpose.slice(1))}
                                </span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-800 mb-2 truncate">
                                ${escapeHtml(property.title)}
                            </h3>
                            <div class="flex items-center text-gray-600 text-sm mb-2">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="truncate">${escapeHtml(property.location)}</span>
                            </div>
                            ${property.area ? `
                            <div class="flex items-center text-gray-600 text-sm mb-3">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                </svg>
                                <span>${escapeHtml(property.area)}</span>
                            </div>
                            ` : ''}
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-2xl font-bold text-blue-600">
                                    ₹${formatPrice(property.price)}
                                </span>
                            </div>
                            <a href="property_details.php?id=${property.id}" 
                               class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                View Details
                            </a>
                        </div>
                    </div>
                `;
            });
            
            propertiesContainer.innerHTML = html;
        }
        
        // Render pagination
        function renderPagination(pagination, currentParams) {
            if (pagination.total_pages <= 1) {
                paginationContainer.innerHTML = '';
                return;
            }
            
            let html = '<nav class="flex items-center space-x-2">';
            
            // Previous button
            if (pagination.current_page > 1) {
                html += `<button onclick="loadPropertiesPage(${pagination.current_page - 1})" 
                         class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                         Previous
                         </button>`;
            }
            
            // Page numbers
            for (let i = 1; i <= pagination.total_pages; i++) {
                if (i === pagination.current_page) {
                    html += `<span class="px-4 py-2 bg-blue-600 text-white rounded-lg">${i}</span>`;
                } else if (i === 1 || i === pagination.total_pages || Math.abs(i - pagination.current_page) <= 2) {
                    html += `<button onclick="loadPropertiesPage(${i})" 
                             class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                             ${i}
                             </button>`;
                } else if (Math.abs(i - pagination.current_page) === 3) {
                    html += '<span class="px-2 py-2 text-gray-500">...</span>';
                }
            }
            
            // Next button
            if (pagination.current_page < pagination.total_pages) {
                html += `<button onclick="loadPropertiesPage(${pagination.current_page + 1})" 
                         class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                         Next
                         </button>`;
            }
            
            html += '</nav>';
            paginationContainer.innerHTML = html;
        }
        
        // Update results count
        function updateResultsCount(pagination) {
            let text = `Showing ${pagination.showing} of ${pagination.total_properties} properties`;
            if (pagination.current_page > 1) {
                text += ` (Page ${pagination.current_page} of ${pagination.total_pages})`;
            }
            resultsCount.textContent = text;
        }
        
        // Global function for pagination buttons
        window.loadPropertiesPage = function(page) {
            loadProperties(page);
        };
        
        // Show error message
        function showError(message) {
            propertiesContainer.innerHTML = `
                <div class="col-span-full bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                    <p class="text-red-600">${escapeHtml(message)}</p>
                </div>
            `;
        }
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

// Helper function to format price
function formatPrice(price) {
    return parseFloat(price).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// Confirmation dialog
function confirmAction(message) {
    return confirm(message);
}

// Show toast notification
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 ${
        type === 'success' ? 'bg-green-600' :
        type === 'error' ? 'bg-red-600' :
        type === 'warning' ? 'bg-yellow-600' :
        'bg-blue-600'
    }`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
