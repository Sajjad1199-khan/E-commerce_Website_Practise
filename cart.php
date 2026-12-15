<?php
// cart.php - LUMINA
// Cart page with database integration
$page_title = 'Cart | LUMINA';
session_start();
require_once 'config/database.php';

// Get cart items for logged in user (or use session)
$cart_items = [];
$cart_count = 0;
$cart_total = 0;

if (isset($_SESSION['user_id'])) {
    $cart_items = getCartItems($_SESSION['user_id']);
    $cart_count = getCartCount($_SESSION['user_id']);
    foreach ($cart_items as $item) {
        $cart_total += $item['price'] * $item['quantity'];
    }
} else {
    // For guest users, use session cart
    if (isset($_SESSION['guest_cart']) && !empty($_SESSION['guest_cart'])) {
        $cart_items = $_SESSION['guest_cart'];
        $cart_count = count($cart_items);
        foreach ($cart_items as $item) {
            $cart_total += $item['price'] * $item['quantity'];
        }
    }
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    if ($quantity < 1) $quantity = 1;
    
    if ($action === 'add' && $product_id > 0) {
        if (isset($_SESSION['user_id'])) {
            // Check if product already in cart
            $stmt = $pdo->prepare('SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$_SESSION['user_id'], $product_id]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $stmt = $pdo->prepare('UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?');
                $stmt->execute([$quantity, $_SESSION['user_id'], $product_id]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
                $stmt->execute([$_SESSION['user_id'], $product_id, $quantity]);
            }
        } else {
            // Add to session cart
            if (!isset($_SESSION['guest_cart'])) {
                $_SESSION['guest_cart'] = [];
            }
            $found = false;
            foreach ($_SESSION['guest_cart'] as &$item) {
                if ($item['product_id'] == $product_id) {
                    $item['quantity'] += $quantity;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $product = getProductById($product_id);
                if ($product) {
                    $_SESSION['guest_cart'][] = [
                        'product_id' => $product_id,
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'quantity' => $quantity,
                        'image' => getProductImage($product_id),
                        'category' => $product['category']
                    ];
                }
            }
        }
        header('Location: cart.php');
        exit();
    }
    
    if ($action === 'remove' && $product_id > 0) {
        if (isset($_SESSION['user_id'])) {
            $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$_SESSION['user_id'], $product_id]);
        } else {
            $_SESSION['guest_cart'] = array_filter($_SESSION['guest_cart'] ?? [], function($item) use ($product_id) {
                return $item['product_id'] != $product_id;
            });
            $_SESSION['guest_cart'] = array_values($_SESSION['guest_cart']);
        }
        header('Location: cart.php');
        exit();
    }
    
    if ($action === 'update' && $product_id > 0) {
        if ($quantity < 1) $quantity = 1;
        
        if (isset($_SESSION['user_id'])) {
            $stmt = $pdo->prepare('UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?');
            $stmt->execute([$quantity, $_SESSION['user_id'], $product_id]);
        } else {
            foreach ($_SESSION['guest_cart'] as &$item) {
                if ($item['product_id'] == $product_id) {
                    $item['quantity'] = $quantity;
                    break;
                }
            }
        }
        header('Location: cart.php');
        exit();
    }
    
    if ($action === 'clear') {
        if (isset($_SESSION['user_id'])) {
            $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = ?');
            $stmt->execute([$_SESSION['user_id']]);
        } else {
            unset($_SESSION['guest_cart']);
        }
        header('Location: cart.php');
        exit();
    }
}

// Helper function to format price
function formatPrice($amount) {
    return '$' . number_format($amount, 2);
}

// Include header
require_once 'includes/header.php';
?>

<main class="flex-grow pb-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Cart Items Section -->
        <div class="lg:col-span-8">
            <!-- Free Shipping Progress -->
            <div class="glass-panel rounded-xl p-6 mb-6" id="freeShippingBanner">
                <div class="flex justify-between items-end mb-3">
                    <span class="font-label-caps text-label-caps text-on-surface-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-primary">local_shipping</span>
                        Free Shipping
                    </span>
                    <span class="font-body-md text-sm text-primary-fixed-dim" id="shippingMessage">
                        <?php if ($cart_total >= 100): ?>
                        🎉 Free Shipping Unlocked!
                        <?php else: ?>
                        Add $<?php echo number_format(100 - $cart_total, 2); ?> more
                        <?php endif; ?>
                    </span>
                </div>
                <div class="w-full h-2 bg-black/40 rounded-full overflow-hidden border border-white/5">
                    <div class="h-full bg-primary-container glow-cta rounded-full relative overflow-hidden progress-fill" id="progressFill" style="width: <?php echo min(($cart_total / 100) * 100, 100); ?>%;">
                        <div class="absolute inset-0 bg-white/20 animate-pulse"></div>
                    </div>
                </div>
            </div>

            <!-- Cart Items Container -->
            <div id="cartItemsContainer">
                <?php if (empty($cart_items)): ?>
                <div class="glass-panel rounded-2xl p-16 text-center">
                    <div class="flex flex-col items-center">
                        <span class="material-symbols-outlined text-7xl mb-6" style="color:rgba(255,255,255,0.1);">shopping_cart</span>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Your cart is empty</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-md mx-auto mb-8">Looks like you haven't added any items to your cart yet.</p>
                        <a href="shop.php" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container px-8 py-4 rounded-lg font-label-caps text-label-caps glow-cta hover:scale-[1.02] transition-transform">
                            <span class="material-symbols-outlined">store</span>
                            Start Shopping
                        </a>
                    </div>
                </div>
                <?php else: ?>
                <div class="glass-panel rounded-2xl overflow-hidden">
                    <div class="cart-header-grid grid grid-cols-[3fr_1fr_1fr_0.5fr] bg-white/5 px-6 py-4 border-b border-white/10">
                        <span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest">Product</span>
                        <span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest text-center">Quantity</span>
                        <span class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-widest text-right">Price</span>
                        <span></span>
                    </div>
                    <?php foreach ($cart_items as $item): ?>
                    <?php 
                        $item_total = $item['price'] * $item['quantity'];
                        $item_image = isset($item['image_url']) ? $item['image_url'] : (isset($item['image']) ? $item['image'] : getProductImage($item['product_id']));
                        $category = isset($item['category']) ? $item['category'] : '';
                    ?>
                    <div class="cart-item cart-item-grid grid grid-cols-[3fr_1fr_1fr_0.5fr] items-center px-6 py-4 border-b border-white/5" data-id="<?php echo $item['product_id']; ?>">
                        <div class="product-info flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl flex-shrink-0 bg-surface-container-high flex items-center justify-center border border-white/10 overflow-hidden">
                                <?php if ($item_image): ?>
                                <img src="<?php echo htmlspecialchars($item_image); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                <span class="material-symbols-outlined text-2xl text-primary">devices</span>
                                <?php endif; ?>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-body-md text-on-surface truncate"><?php echo htmlspecialchars($item['name']); ?></h4>
                                <span class="font-label-caps text-label-caps text-on-surface-variant text-xs"><?php echo htmlspecialchars($category); ?></span>
                            </div>
                        </div>
                        <div>
                            <div class="quantity-control flex items-center gap-2 bg-white/5 rounded-full px-2 py-1 w-fit mx-auto md:mx-0">
                                <form method="POST" action="" class="inline" style="display:inline;">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                    <input type="hidden" name="quantity" value="<?php echo max(1, $item['quantity'] - 1); ?>">
                                    <button type="submit" class="qty-btn w-7 h-7 rounded-full flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">remove</span>
                                    </button>
                                </form>
                                <span class="font-body-md text-body-md text-on-surface min-w-[24px] text-center"><?php echo $item['quantity']; ?></span>
                                <form method="POST" action="" class="inline" style="display:inline;">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                    <input type="hidden" name="quantity" value="<?php echo $item['quantity'] + 1; ?>">
                                    <button type="submit" class="qty-btn w-7 h-7 rounded-full flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">add</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="item-price font-body-md text-body-md text-primary text-right"><?php echo formatPrice($item_total); ?></div>
                        <div>
                            <form method="POST" action="" class="inline" style="display:inline;">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                <button type="submit" class="remove-item w-8 h-8 rounded-full flex items-center justify-center text-on-surface-variant cursor-pointer transition-all ml-auto hover:bg-red-500/10 hover:text-red-500">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-4 sticky top-[120px]">
            <div class="glass-panel rounded-xl p-8 flex flex-col" id="orderSummary">
                <h2 class="font-headline-sm text-headline-sm text-on-surface mb-6 border-b border-white/10 pb-4">Order Summary</h2>
                
                <div class="space-y-4 mb-6 flex-grow">
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <span class="font-body-md text-body-md">Subtotal</span>
                        <span class="font-body-md text-body-md" id="subtotal"><?php echo formatPrice($cart_total); ?></span>
                    </div>
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <span class="font-body-md text-body-md">Shipping</span>
                        <span class="font-body-md text-body-md" id="shipping"><?php echo $cart_total >= 100 ? 'Free' : '$5.99'; ?></span>
                    </div>
                    <div class="flex justify-between items-center text-on-surface-variant">
                        <span class="font-body-md text-body-md">Tax (10%)</span>
                        <span class="font-body-md text-body-md" id="tax"><?php echo formatPrice($cart_total * 0.10); ?></span>
                    </div>
                    <div id="discount-row-container"></div>
                </div>

                <!-- Promo Code -->
                <div class="mb-6 relative group">
                    <div class="flex gap-2">
                        <input class="flex-1 bg-black/30 border border-white/10 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors outline-none placeholder-on-surface-variant/50 font-body-md" placeholder="Promo Code" type="text" id="promoInput">
                        <button class="bg-primary/10 border border-primary text-primary px-6 py-3 rounded-lg font-label-caps text-label-caps hover:bg-primary/20 transition-colors" id="applyPromo">Apply</button>
                    </div>
                    <div class="text-xs text-on-surface-variant/60 mt-2">
                        Try: <span class="text-primary cursor-pointer hover:underline promo-hint" data-code="SAVE10">SAVE10</span>, 
                        <span class="text-primary cursor-pointer hover:underline promo-hint" data-code="WELCOME20">WELCOME20</span>, 
                        <span class="text-primary cursor-pointer hover:underline promo-hint" data-code="FREESHIP">FREESHIP</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="flex justify-between items-center pt-4 border-t border-white/10 mb-6">
                    <span class="font-headline-sm text-headline-sm text-on-surface">Total</span>
                    <span class="font-headline-md text-headline-md text-primary" id="total"><?php echo formatPrice($cart_total + ($cart_total >= 100 ? 0 : 5.99) + ($cart_total * 0.10)); ?></span>
                </div>

                <!-- Delivery Estimate -->
                <div class="bg-white/5 rounded-xl p-4 mb-6 border border-white/5">
                    <div class="flex items-center gap-3 text-on-surface-variant">
                        <span class="material-symbols-outlined text-primary">calendar_today</span>
                        <span class="font-body-md text-body-md">Estimated Delivery: <strong class="text-on-surface" id="deliveryDate"><?php echo date('l, F j', strtotime('+5 days')); ?></strong></span>
                    </div>
                </div>

                <!-- Order Note -->
                <div class="mb-6">
                    <textarea id="orderNote" rows="2" placeholder="Add order notes (optional)..." class="w-full bg-black/30 border border-white/10 rounded-lg px-4 py-3 text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors outline-none placeholder-on-surface-variant/50 font-body-md resize-none"></textarea>
                </div>

                <a href="#" class="w-full bg-primary-container text-on-primary-container py-4 rounded-lg font-headline-sm text-[18px] glow-cta flex items-center justify-center gap-2 hover:scale-[1.02] transition-transform text-center">
                    <span class="material-symbols-outlined">lock</span>
                    Proceed to Checkout
                </a>

                <form method="POST" action="">
                    <input type="hidden" name="action" value="clear">
                    <button type="submit" class="w-full mt-3 bg-transparent border border-white/10 text-on-surface-variant py-3 rounded-lg font-label-caps text-label-caps hover:border-error hover:text-error transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">delete_sweep</span>
                        Clear Cart
                    </button>
                </form>

                <a href="shop.php" class="text-center mt-4 text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</main>

<!-- Footer -->
<footer class="relative w-full py-12 px-margin-mobile md:px-margin-desktop bg-surface-container-lowest dark:bg-black border-t border-white/10 mt-auto">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-bento-gap max-w-container-max mx-auto">
        <div class="col-span-1 md:col-span-1 flex flex-col justify-between">
            <div class="font-headline-md text-headline-md text-on-surface mb-4">LUMINA</div>
            <p class="font-label-caps text-label-caps text-on-surface-variant">© 2024 LUMINA Digital Craftsmanship. All rights reserved.</p>
        </div>
        <div class="col-span-1 md:col-span-3 flex flex-wrap justify-end gap-x-8 gap-y-4 items-end">
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Privacy Policy</a>
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Terms of Service</a>
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Shipping Info</a>
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Contact Us</a>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Promo Code
        var promoInput = document.getElementById('promoInput');
        var applyPromo = document.getElementById('applyPromo');
        var discountRow = document.getElementById('discount-row-container');
        var totalEl = document.getElementById('total');
        var subtotalEl = document.getElementById('subtotal');
        var shippingEl = document.getElementById('shipping');
        var taxEl = document.getElementById('tax');
        
        var discountApplied = false;
        var discountAmount = 0;
        var discountCode = '';
        
        function formatPrice(amount) {
            return '$' + amount.toFixed(2);
        }
        
        function calculateTotals() {
            var subtotal = <?php echo $cart_total; ?>;
            var shipping = subtotal >= 100 ? 0 : 5.99;
            var tax = subtotal * 0.10;
            var total = subtotal + shipping + tax;
            
            if (discountApplied) {
                if (discountCode === 'FREESHIP') {
                    shipping = 0;
                    total = subtotal + tax;
                } else {
                    total = total - discountAmount;
                }
            }
            
            return { subtotal: subtotal, shipping: shipping, tax: tax, total: total };
        }
        
        function updateTotals() {
            var totals = calculateTotals();
            subtotalEl.textContent = formatPrice(totals.subtotal);
            shippingEl.textContent = totals.shipping === 0 ? 'Free' : formatPrice(totals.shipping);
            taxEl.textContent = formatPrice(totals.tax);
            totalEl.textContent = formatPrice(totals.total);
        }
        
        applyPromo.addEventListener('click', function() {
            var code = promoInput.value.trim().toUpperCase();
            
            if (!code) {
                alert('Please enter a promo code.');
                return;
            }
            
            if (discountApplied) {
                alert('Promo code already applied!');
                return;
            }
            
            var subtotal = <?php echo $cart_total; ?>;
            var shipping = subtotal >= 100 ? 0 : 5.99;
            
            if (code === 'SAVE10') {
                discountAmount = subtotal * 0.10;
                discountApplied = true;
                discountCode = 'SAVE10';
                discountRow.innerHTML = `
                    <div class="flex justify-between items-center text-primary">
                        <span class="font-body-md text-body-md">Discount (SAVE10)</span>
                        <span class="font-body-md text-body-md">-${formatPrice(discountAmount)}</span>
                    </div>
                `;
                showToast('🎉 Promo code SAVE10 applied! 10% off');
                updateTotals();
            } else if (code === 'WELCOME20') {
                discountAmount = subtotal * 0.20;
                discountApplied = true;
                discountCode = 'WELCOME20';
                discountRow.innerHTML = `
                    <div class="flex justify-between items-center text-primary">
                        <span class="font-body-md text-body-md">Discount (WELCOME20)</span>
                        <span class="font-body-md text-body-md">-${formatPrice(discountAmount)}</span>
                    </div>
                `;
                showToast('🎉 Welcome discount! 20% off applied');
                updateTotals();
            } else if (code === 'FREESHIP') {
                discountAmount = shipping;
                discountApplied = true;
                discountCode = 'FREESHIP';
                discountRow.innerHTML = `
                    <div class="flex justify-between items-center text-primary">
                        <span class="font-body-md text-body-md">Free Shipping (FREESHIP)</span>
                        <span class="font-body-md text-body-md">✓</span>
                    </div>
                `;
                showToast('🚚 Free shipping applied!');
                updateTotals();
            } else {
                alert('❌ Invalid promo code. Try SAVE10, WELCOME20, or FREESHIP');
            }
            promoInput.value = '';
        });
        
        // Promo hint clicks
        document.querySelectorAll('.promo-hint').forEach(function(el) {
            el.addEventListener('click', function() {
                promoInput.value = el.dataset.code;
                applyPromo.click();
            });
        });
        
        // Toast message
        function showToast(message) {
            var toast = document.createElement('div');
            toast.className = 'toast-msg show';
            toast.textContent = message;
            toast.style.cssText = `
                position: fixed;
                bottom: 30px;
                right: 30px;
                background: rgba(0, 240, 255, 0.15);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(0, 240, 255, 0.3);
                color: #dbfcff;
                padding: 16px 28px;
                border-radius: 60px;
                font-weight: 500;
                z-index: 1000;
                box-shadow: 0 5px 30px rgba(0, 0, 0, 0.5);
                opacity: 1;
                transform: translateY(0);
                transition: all 0.3s ease;
            `;
            document.body.appendChild(toast);
            setTimeout(function() {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(20px)';
                setTimeout(function() {
                    toast.remove();
                }, 500);
            }, 3000);
        }
    });
</script>

</body>
</html>