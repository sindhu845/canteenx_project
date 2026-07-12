<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Sample food items (In real application, fetch from database)
$food_items = [
    ['id' => 1, 'name' => 'Chicken Noodles', 'price' => 80, 'image' => 'noodles.jpg', 'available' => true],
    ['id' => 2, 'name' => 'Vegetable Pizza', 'price' => 120, 'image' => 'pizza.jpg', 'available' => true],
    ['id' => 3, 'name' => 'Chicken Burger', 'price' => 60, 'image' => 'burger.jpg', 'available' => true],
    ['id' => 4, 'name' => 'French Fries', 'price' => 50, 'image' => 'fries.jpg', 'available' => true],
    ['id' => 5, 'name' => 'Cold Coffee', 'price' => 40, 'image' => 'coffee.jpg', 'available' => true],
    ['id' => 6, 'name' => 'Paneer Tikka', 'price' => 100, 'image' => 'paneer.jpg', 'available' => false],
    ['id' => 7, 'name' => 'Chicken Biryani', 'price' => 150, 'image' => 'biryani.jpg', 'available' => true],
    ['id' => 8, 'name' => 'Chocolate Shake', 'price' => 70, 'image' => 'shake.jpg', 'available' => true],
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo getTheme(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Canteen-X</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar dashboard-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-utensils logo-icon"></i>
                <h1>Canteen-<span class="brand-x">X</span></h1>
                <span class="user-welcome">Welcome, <?php echo $_SESSION['user_name']; ?>!</span>
            </div>
            
            <div class="nav-menu">
                <button id="themeToggle" class="theme-btn">
                    <i class="fas fa-moon"></i> <span id="themeText"><?php echo getTheme() === 'dark' ? 'Light Mode' : 'Dark Mode'; ?></span>
                </button>
                <div class="cart-icon" id="cartIcon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </div>
                <a href="logout.php" class="nav-btn logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Timer Banner -->
    <div class="timer-banner" id="timerBanner">
        <div class="timer-container">
            <i class="fas fa-clock"></i>
            <div class="timer-text">
                <span>Order Pickup Time:</span>
                <div class="timer-display" id="timerDisplay">30:00</div>
            </div>
            <div class="timer-note">
                <i class="fas fa-exclamation-circle"></i>
                Collect your order within 30 minutes after payment
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-container">
        <!-- Sidebar Cart -->
        <div class="sidebar-cart" id="sidebarCart">
            <div class="cart-header">
                <h3><i class="fas fa-shopping-cart"></i> Your Order</h3>
                <button class="close-cart" id="closeCart">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="cart-items" id="cartItems">
                <!-- Cart items will be added here dynamically -->
                <div class="empty-cart">
                    <i class="fas fa-shopping-basket"></i>
                    <p>Your cart is empty</p>
                    <p class="empty-text">Add items from the menu</p>
                </div>
            </div>
            
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="cartSubtotal">₹0</span>
                </div>
                <div class="summary-row">
                    <span>GST (5%)</span>
                    <span id="cartGST">₹0</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="cartTotal">₹0</span>
                </div>
                
                <button class="btn btn-primary btn-block" id="checkoutBtn" disabled>
                    <i class="fas fa-credit-card"></i> Proceed to Payment (₹<span id="checkoutTotal">0</span>)
                </button>
                
                <p class="payment-note">
                    <i class="fas fa-info-circle"></i>
                    Digital payments only - No cash accepted
                </p>
            </div>
        </div>

        <!-- Menu Section -->
        <div class="menu-container">
            <div class="menu-header">
                <h2><i class="fas fa-utensils"></i> Today's Menu</h2>
                <div class="menu-filters">
                    <button class="filter-btn active" data-filter="all">All Items</button>
                    <button class="filter-btn" data-filter="available">Available Now</button>
                    <button class="filter-btn" data-filter="unavailable">Not Available</button>
                </div>
            </div>
            
            <div class="menu-grid" id="menuGrid">
                <?php foreach ($food_items as $item): ?>
                    <div class="food-card" data-id="<?php echo $item['id']; ?>" 
                         data-available="<?php echo $item['available'] ? 'true' : 'false'; ?>">
                        <div class="food-image">
                            <img src="https://images.unsplash.com/photo-<?php 
                                $images = [
                                    '1568901346375-23c9450c58cd', // burger
                                    '1565953522043-bfaa0e6a3e0c', // pizza
                                    '1585036156177-d8931608b2f9', // noodles
                                    '1541593164775-94184675f8d0', // fries
                                    '1490818387583-1baba5e638af', // coffee
                                    '1565550257957-4782c4a23c88', // paneer
                                    '1589302168065-997d3ceb5d1d', // biryani
                                    '1577805947697-33602bc7348f'  // shake
                                ];
                                echo $images[$item['id']-1];
                            ?>?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" 
                                 alt="<?php echo $item['name']; ?>">
                            <?php if (!$item['available']): ?>
                                <div class="unavailable-overlay">
                                    <i class="fas fa-times-circle"></i>
                                    <span>Not Available</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="food-info">
                            <h3><?php echo $item['name']; ?></h3>
                            <p class="food-price">₹<?php echo $item['price']; ?></p>
                            
                            <?php if ($item['available']): ?>
                                <div class="quantity-controls">
                                    <button class="qty-btn minus" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" class="qty-input" 
                                           id="qty-<?php echo $item['id']; ?>" 
                                           value="0" min="0" max="10" readonly>
                                    <button class="qty-btn plus" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                
                                <button class="add-to-cart" onclick="addToCart(<?php echo $item['id']; ?>)">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            <?php else: ?>
                                <button class="add-to-cart unavailable" disabled>
                                    <i class="fas fa-ban"></i> Currently Unavailable
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal-overlay" id="paymentModal">
        <div class="modal-content payment-modal">
            <div class="modal-header">
                <h2><i class="fas fa-credit-card"></i> Confirm Your Order</h2>
                <button class="close-modal" id="closePaymentModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <div id="orderItemsList">
                        <!-- Order items will be added here -->
                    </div>
                    <div class="order-total">
                        <span>Total Amount:</span>
                        <span id="modalTotal">₹0</span>
                    </div>
                </div>
                
                <div class="payment-options">
                    <h3>Select Payment Method</h3>
                    <div class="payment-methods">
                        <label class="payment-method">
                            <input type="radio" name="payment" value="upi" checked>
                            <div class="method-content">
                                <i class="fas fa-mobile-alt"></i>
                                <div>
                                    <span>UPI Payment</span>
                                    <small>Google Pay, PhonePe, Paytm</small>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-method">
                            <input type="radio" name="payment" value="card">
                            <div class="method-content">
                                <i class="fas fa-credit-card"></i>
                                <div>
                                    <span>Debit/Credit Card</span>
                                    <small>Visa, MasterCard, RuPay</small>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-method">
                            <input type="radio" name="payment" value="netbanking">
                            <div class="method-content">
                                <i class="fas fa-university"></i>
                                <div>
                                    <span>Net Banking</span>
                                    <small>All major banks</small>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="payment-actions">
                    <button class="btn btn-secondary" id="cancelPayment">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button class="btn btn-primary" id="confirmPayment">
                        <i class="fas fa-lock"></i> Pay Now
                    </button>
                </div>
                
                <div class="security-note">
                    <i class="fas fa-shield-alt"></i>
                    <p>Your payment is secured with 256-bit SSL encryption</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal-overlay" id="successModal">
        <div class="modal-content success-modal">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Order Placed Successfully!</h2>
            <p class="success-message">Your order has been confirmed and payment received.</p>
            
            <div class="order-details">
                <div class="detail-item">
                    <i class="fas fa-receipt"></i>
                    <div>
                        <span>Order ID</span>
                        <strong>ORD<?php echo date('YmdHis'); ?></strong>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <span>Pickup Time</span>
                        <strong id="pickupTime">--:--</strong>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <span>Pickup Location</span>
                        <strong>College Canteen, Ground Floor</strong>
                    </div>
                </div>
            </div>
            
            <div class="timer-container-success">
                <div class="timer-circle">
                    <div class="timer-progress" id="timerProgress"></div>
                    <div class="timer-text-success">
                        <span id="successTimer">30:00</span>
                        <small>minutes left</small>
                    </div>
                </div>
                <p class="timer-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Please collect your order within the timer duration
                </p>
            </div>
            
            <div class="success-actions">
                <button class="btn btn-primary" onclick="window.location.reload()">
                    <i class="fas fa-shopping-cart"></i> Order Again
                </button>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Back to Menu
                </a>
            </div>
            
            <div class="success-note">
                <i class="fas fa-info-circle"></i>
                <p>Show your Order ID at the canteen counter to collect your food</p>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        // Cart management
        let cart = {};
        let timerInterval = null;
        let totalTime = 30 * 60; // 30 minutes in seconds

        // Initialize cart from localStorage
        function initCart() {
            const savedCart = localStorage.getItem('canteenXCart');
            if (savedCart) {
                cart = JSON.parse(savedCart);
                updateCartDisplay();
            }
        }

        // Update quantity
        function updateQuantity(itemId, change) {
            const input = document.getElementById(`qty-${itemId}`);
            let newValue = parseInt(input.value) + change;
            
            if (newValue < 0) newValue = 0;
            if (newValue > 10) newValue = 10;
            
            input.value = newValue;
        }

        // Add to cart
        function addToCart(itemId) {
            const input = document.getElementById(`qty-${itemId}`);
            const quantity = parseInt(input.value);
            
            if (quantity === 0) {
                showAlert('Please select quantity first!', 'error');
                return;
            }
            
            // Find item details
            const itemElement = document.querySelector(`[data-id="${itemId}"]`);
            const itemName = itemElement.querySelector('h3').textContent;
            const itemPrice = parseInt(itemElement.querySelector('.food-price').textContent.replace('₹', ''));
            
            if (cart[itemId]) {
                cart[itemId].quantity += quantity;
            } else {
                cart[itemId] = {
                    name: itemName,
                    price: itemPrice,
                    quantity: quantity
                };
            }
            
            // Reset quantity input
            input.value = 0;
            
            // Update cart and save
            updateCartDisplay();
            saveCart();
            
            showAlert(`${quantity} x ${itemName} added to cart!`, 'success');
        }

        // Update cart display
        function updateCartDisplay() {
            const cartItems = document.getElementById('cartItems');
            const cartCount = document.getElementById('cartCount');
            const cartSubtotal = document.getElementById('cartSubtotal');
            const cartGST = document.getElementById('cartGST');
            const cartTotal = document.getElementById('cartTotal');
            const checkoutBtn = document.getElementById('checkoutBtn');
            const checkoutTotal = document.getElementById('checkoutTotal');
            
            let itemCount = 0;
            let subtotal = 0;
            
            // Clear cart items
            cartItems.innerHTML = '';
            
            if (Object.keys(cart).length === 0) {
                cartItems.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-basket"></i>
                        <p>Your cart is empty</p>
                        <p class="empty-text">Add items from the menu</p>
                    </div>
                `;
                checkoutBtn.disabled = true;
            } else {
                // Add each item to cart display
                for (const [id, item] of Object.entries(cart)) {
                    itemCount += item.quantity;
                    const itemTotal = item.price * item.quantity;
                    subtotal += itemTotal;
                    
                    const cartItem = document.createElement('div');
                    cartItem.className = 'cart-item';
                    cartItem.innerHTML = `
                        <div class="cart-item-info">
                            <h4>${item.name}</h4>
                            <p>₹${item.price} × ${item.quantity}</p>
                        </div>
                        <div class="cart-item-actions">
                            <span class="cart-item-total">₹${itemTotal}</span>
                            <button class="remove-item" onclick="removeFromCart(${id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                    cartItems.appendChild(cartItem);
                }
                
                checkoutBtn.disabled = false;
            }
            
            // Calculate totals
            const gst = subtotal * 0.05;
            const total = subtotal + gst;
            
            // Update display
            cartCount.textContent = itemCount;
            cartSubtotal.textContent = `₹${subtotal}`;
            cartGST.textContent = `₹${gst.toFixed(2)}`;
            cartTotal.textContent = `₹${total.toFixed(2)}`;
            checkoutTotal.textContent = total.toFixed(2);
        }

        // Remove from cart
        function removeFromCart(itemId) {
            if (cart[itemId]) {
                delete cart[itemId];
                updateCartDisplay();
                saveCart();
            }
        }

        // Save cart to localStorage
        function saveCart() {
            localStorage.setItem('canteenXCart', JSON.stringify(cart));
        }

        // Show alert
        function showAlert(message, type) {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                ${message}
            `;
            
            document.body.appendChild(alert);
            
            setTimeout(() => {
                alert.remove();
            }, 3000);
        }

        // Checkout process
        document.getElementById('checkoutBtn').addEventListener('click', function() {
            if (Object.keys(cart).length === 0) return;
            
            // Update order summary in modal
            const orderItemsList = document.getElementById('orderItemsList');
            const modalTotal = document.getElementById('modalTotal');
            
            let itemsHTML = '';
            let total = 0;
            
            for (const [id, item] of Object.entries(cart)) {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                itemsHTML += `
                    <div class="order-item">
                        <span>${item.name} × ${item.quantity}</span>
                        <span>₹${itemTotal}</span>
                    </div>
                `;
            }
            
            const gst = total * 0.05;
            total += gst;
            
            orderItemsList.innerHTML = itemsHTML + `
                <div class="order-item">
                    <span>GST (5%)</span>
                    <span>₹${gst.toFixed(2)}</span>
                </div>
            `;
            
            modalTotal.textContent = `₹${total.toFixed(2)}`;
            
            // Show payment modal
            document.getElementById('paymentModal').classList.add('active');
        });

        // Payment confirmation
        document.getElementById('confirmPayment').addEventListener('click', function() {
            // In real application, integrate with payment gateway here
            
            // Simulate payment processing
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            this.disabled = true;
            
            setTimeout(() => {
                // Set pickup time (30 minutes from now)
                const now = new Date();
                now.setMinutes(now.getMinutes() + 30);
                const pickupTime = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                
                document.getElementById('pickupTime').textContent = pickupTime;
                
                // Start timer
                startTimer();
                
                // Show success modal
                document.getElementById('paymentModal').classList.remove('active');
                document.getElementById('successModal').classList.add('active');
                
                // Clear cart
                cart = {};
                localStorage.removeItem('canteenXCart');
                updateCartDisplay();
            }, 2000);
        });

        // Start 30-minute timer
        function startTimer() {
            let timeLeft = totalTime;
            
            timerInterval = setInterval(() => {
                timeLeft--;
                
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                
                // Update all timer displays
                const timerDisplay = document.getElementById('timerDisplay');
                const successTimer = document.getElementById('successTimer');
                
                if (timerDisplay) timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                if (successTimer) successTimer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                // Update progress circle
                const progress = document.getElementById('timerProgress');
                if (progress) {
                    const circumference = 2 * Math.PI * 45;
                    const offset = circumference - (timeLeft / totalTime) * circumference;
                    progress.style.strokeDashoffset = offset;
                }
                
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    showAlert('Time\'s up! Please place a new order.', 'error');
                }
            }, 1000);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initCart();
            
            // Cart toggle
            document.getElementById('cartIcon').addEventListener('click', function() {
                document.getElementById('sidebarCart').classList.toggle('active');
            });
            
            document.getElementById('closeCart').addEventListener('click', function() {
                document.getElementById('sidebarCart').classList.remove('active');
            });
            
            // Close payment modal
            document.getElementById('closePaymentModal').addEventListener('click', function() {
                document.getElementById('paymentModal').classList.remove('active');
            });
            
            document.getElementById('cancelPayment').addEventListener('click', function() {
                document.getElementById('paymentModal').classList.remove('active');
            });
            
            // Filter menu items
            document.querySelectorAll('.filter-btn').forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filter = this.dataset.filter;
                    const foodCards = document.querySelectorAll('.food-card');
                    
                    foodCards.forEach(card => {
                        const isAvailable = card.dataset.available === 'true';
                        
                        switch(filter) {
                            case 'all':
                                card.style.display = 'block';
                                break;
                            case 'available':
                                card.style.display = isAvailable ? 'block' : 'none';
                                break;
                            case 'unavailable':
                                card.style.display = !isAvailable ? 'block' : 'none';
                                break;
                        }
                    });
                });
            });
            
            // Theme toggle
            document.getElementById('themeToggle').addEventListener('click', function() {
                fetch('toggle_theme.php')
                    .then(response => response.text())
                    .then(data => {
                        document.documentElement.setAttribute('data-theme', data);
                        const themeText = document.getElementById('themeText');
                        themeText.textContent = data === 'dark' ? 'Light Mode' : 'Dark Mode';
                        const icon = this.querySelector('i');
                        icon.className = data === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
                    });
            });
        });
    </script>
</body>
</html>