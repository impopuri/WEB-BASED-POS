// POS System JavaScript Functions

// Show category products
function showCategory(category) {
    // Hide all category products
    document.querySelectorAll('.category-products').forEach(el => el.classList.add('hidden'));
    
    // Show selected category
    document.getElementById('category-' + category).classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('.category-tab').forEach(tab => {
        tab.classList.remove('text-yellow-600', 'border-b-2', 'border-yellow-600');
        tab.classList.add('text-gray-600');
    });
    document.getElementById('tab-' + category).classList.remove('text-gray-600');
    document.getElementById('tab-' + category).classList.add('text-yellow-600', 'border-b-2', 'border-yellow-600');
}

// Add product to cart
function addProduct(productId, productName, price) {
    const formData = new FormData();
    formData.append('action', 'add_item');
    formData.append('product_id', productId);
    formData.append('product_name', productName);
    formData.append('price', price);
    formData.append('quantity', 1);
    
    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            Swal.fire('Error', data.message || 'Failed to add item', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred', 'error');
    });
}

// Add custom item
function addCustomItem() {
    const name = document.getElementById('custom-item-name').value.trim();
    const price = parseFloat(document.getElementById('custom-item-price').value);
    
    if (!name || isNaN(price) || price <= 0) {
        Swal.fire('Error', 'Please enter valid item name and price', 'error');
        return;
    }
    
    addProduct(0, name, price);
    document.getElementById('custom-item-name').value = '';
    document.getElementById('custom-item-price').value = '';
}

// Update quantity
function updateQuantity(index, change) {
    const formData = new FormData();
    formData.append('action', 'update_quantity');
    formData.append('index', index);
    
    // Get current quantity from DOM
    const itemElement = document.querySelector(`.order-item[data-index="${index}"]`);
    const quantityElement = itemElement.querySelector('.quantity');
    const currentQuantity = parseInt(quantityElement.textContent);
    const newQuantity = Math.max(0, currentQuantity + change);
    
    formData.append('quantity', newQuantity);
    
    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred', 'error');
    });
}

// Remove item
function removeItem(index) {
    Swal.fire({
        title: 'Remove Item?',
        text: 'Are you sure you want to remove this item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, remove it'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('action', 'remove_item');
            formData.append('index', index);
            
            fetch('process_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'An error occurred', 'error');
            });
        }
    });
}

// Set customer name
function setCustomerName() {
    const name = document.getElementById('customer-name').value;
    const formData = new FormData();
    formData.append('action', 'set_customer');
    formData.append('name', name);
    
    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Silent update
    })
    .catch(error => console.error('Error:', error));
}

// Calculate delivery fee based on distance
function calculateDeliveryFee() {
    const distanceInput = document.getElementById('delivery-distance');
    if (!distanceInput) {
        console.error('Delivery distance input not found');
        return;
    }
    
    const distance = parseFloat(distanceInput.value) || 0;
    let fee = 0;
    
    // Formula: First km = ₱15, Additional km = ₱10
    if (distance > 0) {
        if (distance <= 1) {
            fee = 15; // First km = ₱15
        } else {
            // First km ₱15 + (additional km × ₱10)
            const additionalKm = distance - 1;
            fee = 15 + (additionalKm * 10);
        }
    }
    
    // Update display immediately
    const feeElement = document.getElementById('delivery-fee');
    if (feeElement) {
        const formattedFee = fee.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        feeElement.textContent = formattedFee;
        console.log('Delivery fee updated:', fee, 'for distance:', distance);
    } else {
        console.error('Delivery fee element not found');
    }
    
    // Update total immediately
    updateTotal();
    
    // Save to session (async, don't wait)
    const locationInput = document.getElementById('delivery-location');
    const location = locationInput ? locationInput.value.trim() : '';
    
    const formData = new FormData();
    formData.append('action', 'set_delivery_distance');
    formData.append('distance', distance);
    formData.append('location', location);
    
    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.fee !== undefined) {
            // Update fee display with server value (should match)
            if (feeElement) {
                const formattedFee = parseFloat(data.fee).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                feeElement.textContent = formattedFee;
                updateTotal();
            }
        }
    })
    .catch(error => console.error('Error saving delivery distance:', error));
}

// Clear delivery
function clearDelivery() {
    const distanceInput = document.getElementById('delivery-distance');
    const locationInput = document.getElementById('delivery-location');
    if (distanceInput) distanceInput.value = '';
    if (locationInput) locationInput.value = '';
    calculateDeliveryFee();
}

// Update total when delivery fee changes
function updateTotal() {
    const subtotal = parseFloat(document.getElementById('subtotal').textContent.replace(/,/g, '')) || 0;
    const deliveryFee = parseFloat(document.getElementById('delivery-fee').textContent.replace(/,/g, '')) || 0;
    const total = subtotal + deliveryFee;
    document.getElementById('total').textContent = total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    calculateChange();
}

// Calculate change
function calculateChange() {
    const total = parseFloat(document.getElementById('total').textContent.replace(/,/g, '')) || 0;
    const received = parseFloat(document.getElementById('amount-received').value) || 0;
    const change = Math.max(0, received - total);
    document.getElementById('change-amount').textContent = change.toFixed(2);
}

// Initialize delivery fee calculation on page load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize delivery fee calculation
    const distanceInput = document.getElementById('delivery-distance');
    if (distanceInput && distanceInput.value) {
        calculateDeliveryFee();
    }
    
    // Ensure custom item button is visible
    const customItemButton = document.querySelector('button[onclick="addCustomItem()"]');
    if (customItemButton) {
        customItemButton.style.display = 'block';
        customItemButton.style.visibility = 'visible';
    }
});

// Reset order
function resetOrder() {
    Swal.fire({
        title: 'Reset Order?',
        text: 'This will clear all items in the current order. Continue?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, reset it'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('action', 'clear_cart');
            
            fetch('process_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'An error occurred', 'error');
            });
        }
    });
}

// Process payment
function processPayment() {
    const total = parseFloat(document.getElementById('total').textContent.replace(/,/g, '')) || 0;
    const received = parseFloat(document.getElementById('amount-received').value) || 0;
    const change = received - total;
    const paymentMethod = document.getElementById('payment-method').value;
    const customerName = document.getElementById('customer-name').value.trim();
    
    if (total <= 0) {
        Swal.fire('Error', 'Please add items to the order', 'error');
        return;
    }
    
    if (paymentMethod === 'Cash' && received < total) {
        Swal.fire('Error', 'Amount received is less than total amount', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Confirm Payment?',
        html: `
            <div class="text-left">
                <p><strong>Total:</strong> ₱${total.toFixed(2)}</p>
                <p><strong>Received:</strong> ₱${received.toFixed(2)}</p>
                <p><strong>Change:</strong> ₱${change.toFixed(2)}</p>
                <p><strong>Payment Method:</strong> ${paymentMethod}</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Confirm Payment'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit payment
            const formData = new FormData();
            formData.append('customer_name', customerName);
            formData.append('subtotal', document.getElementById('subtotal').textContent.replace(/,/g, ''));
            formData.append('delivery_fee', document.getElementById('delivery-fee').textContent.replace(/,/g, ''));
            formData.append('total', total);
            formData.append('received', received);
            formData.append('change_amount', change);
            formData.append('payment_method', paymentMethod);
            
            fetch('save_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Payment Successful!',
                        text: 'Order saved successfully',
                        icon: 'success',
                        confirmButtonText: 'View Receipt'
                    }).then(() => {
                        window.location.href = 'receipt.php?order_id=' + data.order_id;
                    });
                } else {
                    console.error('Save order error:', data);
                    Swal.fire({
                        title: 'Error',
                        html: '<p>' + (data.message || 'Failed to process payment') + '</p>' + 
                              (data.sql_error ? '<p class="text-xs text-gray-500 mt-2">SQL Error: ' + data.sql_error + '</p>' : ''),
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred: ' + error.message,
                    icon: 'error'
                });
            });
        }
    });
}

// View order details
function viewOrder(orderId) {
    window.location.href = 'receipt.php?order_id=' + orderId;
}

