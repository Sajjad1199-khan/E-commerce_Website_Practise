<?php
// product-details.php - LUMINA
// Product details page with database integration
$page_title = 'Product Details | LUMINA';
require_once 'includes/header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$product = getProductById($product_id);

// If product not found, redirect to shop
if (!$product) {
    header('Location: shop.php');
    exit();
}

// Get product images and variations
$images = getProductImages($product_id);
$variations = getProductVariations($product_id);

// Generate stars function
function renderStars($rating) {
    $stars = '';
    $full = floor($rating);
    for ($i = 0; $i < $full; $i++) {
        $stars .= '<span class="material-symbols-outlined text-sm star-filled">star</span>';
    }
    $half = $rating - $full;
    if ($half >= 0.5) {
        $stars .= '<span class="material-symbols-outlined text-sm star-filled">star_half</span>';
        $full++;
    }
    $empty = 5 - $full;
    for ($i = 0; $i < $empty; $i++) {
        $stars .= '<span class="material-symbols-outlined text-sm star-empty">star</span>';
    }
    return $stars;
}

// Get main image
$main_image = getProductImage($product_id);
$gallery_images = array_column($images, 'image_url');
if (empty($gallery_images)) {
    $gallery_images = [$main_image];
}

// Variation types for display
$variation_types = array_unique(array_column($variations, 'variation_type'));
?>

<main class="pt-32 pb-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        
        <!-- Product Images -->
        <div class="space-y-4">
            <div class="glass-panel rounded-2xl overflow-hidden border border-white/10 main-image-container">
                <img src="<?php echo htmlspecialchars($main_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-[500px] object-cover product-img" id="main-product-img">
            </div>
            
            <!-- Variation Thumbnails -->
            <?php if (!empty($variations)): ?>
            <div class="flex flex-wrap gap-2">
                <?php 
                $displayed_variations = array_slice($variations, 0, 5);
                foreach ($displayed_variations as $index => $variation): 
                ?>
                <div class="variation-thumb <?php echo $index === 0 ? 'active' : ''; ?> w-20 h-20 rounded-xl overflow-hidden border border-white/10 cursor-pointer" 
                     data-img="<?php echo htmlspecialchars($variation['image_url'] ?? $main_image); ?>" 
                     data-name="<?php echo htmlspecialchars($variation['variation_value']); ?>"
                     onclick="changeVariation(this)">
                    <img src="<?php echo htmlspecialchars($variation['image_url'] ?? $main_image); ?>" alt="<?php echo htmlspecialchars($variation['variation_value']); ?>" class="w-full h-full object-cover">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <!-- Gallery Thumbnails -->
            <div class="grid grid-cols-3 gap-2">
                <?php foreach ($gallery_images as $img): ?>
                <div class="glass-panel rounded-xl overflow-hidden border border-white/10 cursor-pointer hover:border-primary/40 transition-colors" onclick="changeMainImage('<?php echo htmlspecialchars($img); ?>')">
                    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-24 object-cover">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Product Info -->
        <div class="space-y-6">
            
            <h1 class="font-headline-md text-headline-md text-on-surface leading-tight">
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>
            
            <!-- Rating -->
            <div class="flex items-center gap-3">
                <div class="flex">
                    <?php echo renderStars($product['rating'] ?? 0); ?>
                </div>
                <span class="font-body-md text-body-md text-on-surface-variant">
                    <?php echo $product['rating'] ?? 0; ?> (<?php echo number_format($product['rating_count'] ?? 0); ?>)
                </span>
            </div>
            
            <!-- Sold Count -->
            <div class="font-body-md text-body-md text-on-surface-variant">
                <?php echo number_format($product['sold_count'] ?? 0); ?> sold
            </div>
            
            <!-- Price -->
            <div class="flex items-center gap-3 flex-wrap">
                <span class="font-headline-md text-headline-md text-primary">
                    $<?php echo number_format($product['price'], 2); ?>
                </span>
                <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                <span class="price-original text-on-surface-variant line-through text-sm">
                    $<?php echo number_format($product['original_price'], 2); ?>
                </span>
                <span class="price-discount bg-red-500 text-white px-2 py-0.5 rounded-full text-xs font-semibold">
                    -<?php echo $product['discount_percent']; ?>%
                </span>
                <?php endif; ?>
            </div>
            
            <!-- Variation Type and Options -->
            <?php if (!empty($variation_types)): ?>
            <div class="space-y-2 pt-2">
                <div class="font-body-md text-body-md text-on-surface-variant">
                    <span class="font-semibold text-on-surface"><?php echo ucfirst($variation_types[0]); ?>:</span> 
                    <span id="selected-variation" class="text-primary"><?php echo htmlspecialchars($variations[0]['variation_value'] ?? ''); ?></span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($variations as $index => $variation): ?>
                    <button class="variation-btn <?php echo $index === 0 ? 'active' : ''; ?> px-4 py-2 rounded-full border-2 transition-all <?php echo $index === 0 ? 'border-primary bg-primary/10 text-primary' : 'border-white/10 text-on-surface-variant hover:border-primary/30'; ?> text-sm" 
                            data-img="<?php echo htmlspecialchars($variation['image_url'] ?? $main_image); ?>" 
                            data-name="<?php echo htmlspecialchars($variation['variation_value']); ?>"
                            onclick="selectVariation(this)">
                        <?php echo htmlspecialchars($variation['variation_value']); ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Stock Status -->
            <div class="flex items-center gap-4 pt-2">
                <span class="font-body-md text-body-md <?php echo $product['stock_status'] === 'in_stock' ? 'text-green-400' : 'text-yellow-400'; ?> flex items-center gap-1">
                    <span class="material-symbols-outlined text-[18px]">
                        <?php echo $product['stock_status'] === 'in_stock' ? 'check_circle' : 'warning'; ?>
                    </span>
                    <?php echo ucfirst(str_replace('_', ' ', $product['stock_status'] ?? 'in_stock')); ?>
                </span>
                <span class="font-body-md text-body-md text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[18px]">autorenew</span>
                    Easy Return
                </span>
            </div>
            
            <!-- Description -->
            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                <?php echo htmlspecialchars($product['description'] ?? 'No description available.'); ?>
            </p>
            
            <!-- Add to Cart -->
            <div class="flex flex-wrap items-center gap-4 pt-4 border-t border-white/10">
                <div class="flex items-center gap-3 bg-white/5 rounded-full px-4 py-2 border border-white/10">
                    <button class="qty-btn w-8 h-8 rounded-full flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors" id="qty-minus">
                        <span class="material-symbols-outlined text-[18px]">remove</span>
                    </button>
                    <span class="font-body-md text-body-md text-on-surface min-w-[30px] text-center" id="qty-display">1</span>
                    <button class="qty-btn w-8 h-8 rounded-full flex items-center justify-center text-on-surface-variant hover:text-primary transition-colors" id="qty-plus">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                    </button>
                </div>
                <a href="#" class="flex-1 bg-primary text-on-primary font-label-caps text-label-caps uppercase tracking-widest py-4 px-8 rounded-xl glow-btn hover:shadow-[0_0_40px_rgba(0,240,255,0.6)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2 text-center">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    Add to Cart
                </a>
            </div>
            
            <!-- Trust Badges -->
            <div class="flex flex-wrap gap-6 text-on-surface-variant pt-2">
                <a href="#" class="flex items-center gap-1 hover:text-primary transition-colors text-sm">
                    <span class="material-symbols-outlined text-sm">verified_user</span>
                    Trusted Service
                </a>
                <a href="#" class="flex items-center gap-1 hover:text-primary transition-colors text-sm">
                    <span class="material-symbols-outlined text-sm">assignment_return</span>
                    Easy Returns
                </a>
                <a href="#" class="flex items-center gap-1 hover:text-primary transition-colors text-sm">
                    <span class="material-symbols-outlined text-sm">local_shipping</span>
                    Fast Delivery
                </a>
            </div>
        </div>
        
    </div>
    
    <!-- Back to Shop -->
    <div class="mt-12 text-center">
        <a href="shop.php" class="inline-flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors font-body-md text-body-md">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            Continue Shopping
        </a>
    </div>
</main>

<script>
    function changeVariation(element) {
        var thumbs = document.querySelectorAll('.variation-thumb');
        thumbs.forEach(function(t) { t.classList.remove('active'); });
        element.classList.add('active');
        
        var imgSrc = element.dataset.img;
        var mainImg = document.getElementById('main-product-img');
        if (mainImg && imgSrc) {
            mainImg.src = imgSrc;
        }
    }
    
    function selectVariation(element) {
        var btns = document.querySelectorAll('.variation-btn');
        btns.forEach(function(b) {
            b.classList.remove('active', 'border-primary', 'bg-primary/10', 'text-primary');
            b.classList.add('border-white/10', 'text-on-surface-variant');
        });
        element.classList.remove('border-white/10', 'text-on-surface-variant');
        element.classList.add('active', 'border-primary', 'bg-primary/10', 'text-primary');
        
        var selectedName = element.dataset.name;
        var selectedSpan = document.getElementById('selected-variation');
        if (selectedSpan) {
            selectedSpan.textContent = selectedName;
        }
        
        var imgSrc = element.dataset.img;
        var mainImg = document.getElementById('main-product-img');
        if (mainImg && imgSrc) {
            mainImg.src = imgSrc;
        }
        
        var thumbs = document.querySelectorAll('.variation-thumb');
        thumbs.forEach(function(t) {
            t.classList.remove('active');
            if (t.dataset.img === imgSrc) {
                t.classList.add('active');
            }
        });
    }
    
    function changeMainImage(imgSrc) {
        var mainImg = document.getElementById('main-product-img');
        if (mainImg && imgSrc) {
            mainImg.src = imgSrc;
        }
        var thumbs = document.querySelectorAll('.variation-thumb');
        thumbs.forEach(function(t) { t.classList.remove('active'); });
        var btns = document.querySelectorAll('.variation-btn');
        btns.forEach(function(b) {
            b.classList.remove('active', 'border-primary', 'bg-primary/10', 'text-primary');
            b.classList.add('border-white/10', 'text-on-surface-variant');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        var qtyDisplay = document.getElementById('qty-display');
        var qtyMinus = document.getElementById('qty-minus');
        var qtyPlus = document.getElementById('qty-plus');
        var quantity = 1;

        qtyMinus.addEventListener('click', function() {
            if (quantity > 1) {
                quantity--;
                qtyDisplay.textContent = quantity;
            }
        });

        qtyPlus.addEventListener('click', function() {
            quantity++;
            qtyDisplay.textContent = quantity;
        });
    });
</script>

</body>
</html>