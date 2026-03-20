/**
 * Mahamandi Cart Manager
 * Handles all cart operations via AJAX
 */

class CartManager {
    constructor() {
        this.baseUrl = '/api/cart';
        this.axios = window.axios;

        if (!this.axios) {
            console.error('Axios is not loaded. Cart functionality will not work.');
        }
    }

    /**
     * Add item to cart
     * @param {Object} data - { product_id, inventory_id, quantity, notes }
     * @returns {Promise}
     */
    async addToCart(data) {
        try {
            const response = await this.axios.post(`${this.baseUrl}/add`, data);

            if (response.data.success) {
                this.updateCartCount(response.data.cart_count);
                this.showToast('success', response.data.message);
            }

            return response.data;
        } catch (error) {
            const message = error.response?.data?.message || 'Failed to add item to cart';
            this.showToast('error', message);
            throw error;
        }
    }

    /**
     * Update cart item quantity
     * @param {number} itemId
     * @param {number} quantity
     * @returns {Promise}
     */
    async updateQuantity(itemId, quantity) {
        try {
            const response = await this.axios.put(`${this.baseUrl}/update/${itemId}`, { quantity });

            if (response.data.success) {
                this.updateCartCount(response.data.cart_count);
            }

            return response.data;
        } catch (error) {
            const message = error.response?.data?.message || 'Failed to update quantity';
            this.showToast('error', message);
            throw error;
        }
    }

    /**
     * Remove item from cart
     * @param {number} itemId
     * @returns {Promise}
     */
    async removeItem(itemId) {
        try {
            const response = await this.axios.delete(`${this.baseUrl}/remove/${itemId}`);

            if (response.data.success) {
                this.updateCartCount(response.data.cart_count);
                this.showToast('success', response.data.message);
            }

            return response.data;
        } catch (error) {
            const message = error.response?.data?.message || 'Failed to remove item';
            this.showToast('error', message);
            throw error;
        }
    }

    /**
     * Clear entire cart
     * @returns {Promise}
     */
    async clearCart() {
        try {
            const response = await this.axios.delete(`${this.baseUrl}/clear`);

            if (response.data.success) {
                this.updateCartCount(0);
                this.showToast('success', response.data.message);
            }

            return response.data;
        } catch (error) {
            const message = error.response?.data?.message || 'Failed to clear cart';
            this.showToast('error', message);
            throw error;
        }
    }

    /**
     * Get cart count
     * @returns {Promise}
     */
    async getCartCount() {
        try {
            const response = await this.axios.get(`${this.baseUrl}/count`);

            if (response.data.success) {
                this.updateCartCount(response.data.count);
            }

            return response.data;
        } catch (error) {
            console.error('Failed to get cart count:', error);
            throw error;
        }
    }

    /**
     * Validate cart stock before checkout
     * @returns {Promise}
     */
    async validateStock() {
        try {
            const response = await this.axios.get(`${this.baseUrl}/validate`);
            return response.data;
        } catch (error) {
            const message = error.response?.data?.message || 'Failed to validate cart';
            this.showToast('error', message);
            throw error;
        }
    }

    /**
     * Get mini cart data
     * @returns {Promise}
     */
    async getMiniCart() {
        try {
            const response = await this.axios.get(`${this.baseUrl}/mini`);
            return response.data;
        } catch (error) {
            console.error('Failed to get mini cart:', error);
            throw error;
        }
    }

    /**
     * Get detailed cart calculations
     * @returns {Promise}
     */
    async getDetailedCalculations() {
        try {
            const response = await this.axios.get(`${this.baseUrl}/detailed-calculations`);
            return response.data;
        } catch (error) {
            console.error('Failed to get detailed calculations:', error);
            throw error;
        }
    }

    /**
     * Update detailed calculations display
     * @param {Object} data - Detailed calculations data
     */
    updateDetailedCalculationsDisplay(data) {
        if (!data || !data.data) return;

        const calculations = data.data;

        // Update regular format calculations
        this.updateElementText('#regular-subtotal', calculations.regular.subtotal);
        this.updateElementText('#regular-freight', calculations.regular.freight);
        this.updateElementText('#regular-insurance', calculations.regular.insurance);
        this.updateElementText('#regular-misc-charges', calculations.regular.misc_charges);
        this.updateElementText('#regular-discount', calculations.regular.discount);
        this.updateElementText('#regular-tax', calculations.regular.tax);
        this.updateElementText('#regular-total', calculations.regular.total);

        // Update mandi format calculations
        this.updateElementText('#mandi-subtotal', calculations.mandi.subtotal);
        this.updateElementText('#mandi-sorting-charges', calculations.mandi.sorting_charges);
        this.updateElementText('#mandi-packing-charges', calculations.mandi.packing_charges);
        this.updateElementText('#mandi-handling-charges', calculations.mandi.handling_charges);
        this.updateElementText('#mandi-loading-charges', calculations.mandi.loading_charges);
        this.updateElementText('#mandi-tax', calculations.mandi.mandi_tax);
        this.updateElementText('#mandi-primary-commission', calculations.mandi.primary_commission);
        this.updateElementText('#mandi-secondary-commission', calculations.mandi.secondary_commission);
        this.updateElementText('#mandi-discount', calculations.mandi.discount);
        this.updateElementText('#mandi-gst', calculations.mandi.tax);
        this.updateElementText('#mandi-total', calculations.mandi.total);

        // Update grand totals
        this.updateElementText('#grand-subtotal', calculations.grand_total.subtotal);
        this.updateElementText('#grand-additional-charges', calculations.grand_total.additional_charges);
        this.updateElementText('#grand-discount', calculations.grand_total.discount);
        this.updateElementText('#grand-tax', calculations.grand_total.tax);
        this.updateElementText('#grand-total', calculations.grand_total.total);

        // Show/hide sections based on whether they have values
        this.toggleSection('#regular-format-section', this.hasNonZeroValues(calculations.regular));
        this.toggleSection('#mandi-format-section', this.hasNonZeroValues(calculations.mandi));
    }

    /**
     * Helper method to update element text content
     * @param {string} selector
     * @param {string} value
     */
    updateElementText(selector, value) {
        const element = document.querySelector(selector);
        if (element) {
            element.textContent = value;
        }
    }

    /**
     * Helper method to show/hide sections
     * @param {string} selector
     * @param {boolean} show
     */
    toggleSection(selector, show) {
        const element = document.querySelector(selector);
        if (element) {
            element.style.display = show ? 'block' : 'none';
        }
    }

    /**
     * Check if an object has any non-zero values
     * @param {Object} obj
     * @returns {boolean}
     */
    hasNonZeroValues(obj) {
        return Object.values(obj).some(value => {
            const numValue = parseFloat(value.toString().replace(/,/g, ''));
            return numValue > 0;
        });
    }

    /**
     * Update cart count badge in navbar
     * @param {number} count
     */
    updateCartCount(count) {
        const badge = document.querySelector('.cart-count-badge');
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'inline-block' : 'none';
        }

        // Trigger custom event for other components
        window.dispatchEvent(new CustomEvent('cartCountUpdated', {
            detail: { count }
        }));
    }

    /**
     * Show toast notification using SweetAlert2
     * @param {string} type - 'success', 'error', 'warning', 'info'
     * @param {string} message
     */
    showToast(type, message) {
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            Toast.fire({
                icon: type,
                title: message
            });
        } else {
            // Fallback to alert
            console.log(`${type.toUpperCase()}: ${message}`);
            if (type === 'error') {
                alert(message);
            }
        }
    }

    /**
     * Show confirmation dialog
     * @param {string} title
     * @param {string} text
     * @returns {Promise<boolean>}
     */
    async confirm(title, text) {
        if (typeof Swal !== 'undefined') {
            const result = await Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            });

            return result.isConfirmed;
        } else {
            return window.confirm(`${title}\n${text}`);
        }
    }

    /**
     * Initialize add to cart buttons on page
     * Usage: <button class="add-to-cart-btn" data-product-id="1" data-inventory-id="1">Add to Cart</button>
     */
    initAddToCartButtons() {
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.preventDefault();

                const button = e.currentTarget;
                const productId = button.dataset.productId;
                const inventoryId = button.dataset.inventoryId;
                const quantity = button.dataset.quantity || 1;
                const notes = button.dataset.notes || '';

                if (!productId || !inventoryId) {
                    this.showToast('error', 'Invalid product or inventory');
                    return;
                }

                // Disable button during request
                const originalText = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Adding...';

                try {
                    await this.addToCart({
                        product_id: parseInt(productId),
                        inventory_id: parseInt(inventoryId),
                        quantity: parseInt(quantity),
                        notes: notes
                    });

                    button.innerHTML = '<i class="bi bi-check-circle me-1"></i> Added!';

                    setTimeout(() => {
                        button.disabled = false;
                        button.innerHTML = originalText;
                    }, 2000);
                } catch (error) {
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            });
        });
    }

    /**
     * Initialize quantity controls
     * Usage: Wraps .qty-input with .qty-increase and .qty-decrease buttons
     */
    initQuantityControls() {
        // Increase quantity
        document.querySelectorAll('.qty-increase').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const itemId = btn.dataset.itemId;
                const input = document.querySelector(`.qty-input[data-item-id="${itemId}"]`);
                if (input) {
                    input.value = parseInt(input.value) + 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        });

        // Decrease quantity
        document.querySelectorAll('.qty-decrease').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const itemId = btn.dataset.itemId;
                const input = document.querySelector(`.qty-input[data-item-id="${itemId}"]`);
                if (input && parseInt(input.value) > 1) {
                    input.value = parseInt(input.value) - 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        });

        // Quantity input change with debounce
        document.querySelectorAll('.qty-input').forEach(input => {
            let timeoutId;
            input.addEventListener('input', (e) => {
                clearTimeout(timeoutId);
                const itemId = input.dataset.itemId;
                const quantity = Math.max(1, parseInt(input.value) || 1);

                timeoutId = setTimeout(async () => {
                    try {
                        input.disabled = true;
                        await this.updateQuantity(itemId, quantity);
                        // Update UI is handled by cart page JavaScript
                    } catch (error) {
                        // Reset to previous value on error
                    } finally {
                        input.disabled = false;
                    }
                }, 500);
            });
        });
    }
}

// Create global instance
window.cartManager = new CartManager();

// Auto-initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    window.cartManager.initAddToCartButtons();
    window.cartManager.initQuantityControls();

    // Refresh cart count on load
    window.cartManager.getCartCount().catch(() => {
        // Silent fail
    });
});
