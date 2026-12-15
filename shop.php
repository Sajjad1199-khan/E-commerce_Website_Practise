<?php
// shop.php - LUMINA
// Shop page with database integration
$page_title = 'Shop | LUMINA';
require_once 'includes/header.php';

// Debug mode - show errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get products from database
$products = [];
$categories = [];
$product_count = 0;

try {
    // Test database connection first
    if (!testConnection()) {
        throw new Exception('Database connection failed. Please check your database settings.');
    }
    
    $products = getAllProducts(20);
    $categories = getAllCategories();
    $product_count = getProductCount();
    
    // If no products found, show message
    if (empty($products)) {
        $error_message = 'No products found in database. Please add some products.';
    }
} catch (Exception $e) {
    $error_message = $e->getMessage();
    $products = [];
    $categories = [];
}
?>
<main class="w-full max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop pt-40 pb-32 flex flex-col gap-gutter lg:flex-row relative z-10 flex-grow" id="main-content">
    
    <!-- Sidebar Filters -->
    <aside class="w-full lg:w-72 flex-shrink-0 overflow-hidden" id="filter-sidebar">
        <div class="sticky top-32">
            <div class="bg-surface-container-low/80 backdrop-blur-[20px] border border-white/5 rounded-2xl p-6 shadow-[0_4px_30px_rgba(0,0,0,0.5)] flex flex-col gap-8 min-w-[288px]">
                <div class="flex justify-between items-center">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary-fixed-dim" style="font-variation-settings: 'FILL' 1;">tune</span>
                        Filters
                    </h2>
                    <button class="lg:hidden text-on-surface-variant hover:text-primary" id="close-filters-mobile">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <h3 class="font-label-caps text-label-caps text-on-surface-variant tracking-widest">Category</h3>
                    <div class="flex flex-wrap gap-2" id="category-filters">
                        <button class="filter-tag active bg-primary/20 border border-primary text-primary font-body-md text-body-md text-sm px-4 py-1.5 rounded-full transition-colors hover:bg-primary/30" data-category="all">All</button>
                        <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                        <button class="filter-tag bg-white/5 border border-white/10 text-on-surface font-body-md text-body-md text-sm px-4 py-1.5 rounded-full transition-colors hover:bg-white/10 hover:border-white/20" data-category="<?php echo strtolower($category['name']); ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </button>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <button class="filter-tag bg-white/5 border border-white/10 text-on-surface font-body-md text-body-md text-sm px-4 py-1.5 rounded-full transition-colors" data-category="all">No Categories</button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="h-px w-full bg-white/5"></div>
                
                <div class="space-y-4">
                    <h3 class="font-label-caps text-label-caps text-on-surface-variant tracking-widest">Price Range</h3>
                    <div class="relative pt-4 pb-2">
                        <div class="range-slider" id="price-slider">
                            <div class="range-slider-track" id="slider-track" style="left: 10%; right: 24%;"></div>
                            <div class="range-slider-thumb" id="slider-thumb-min" style="left: 10%;"></div>
                            <div class="range-slider-thumb" id="slider-thumb-max" style="left: 76%;"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center font-body-md text-body-md text-sm text-on-surface-variant mt-2">
                        <span id="price-min-val">$10</span>
                        <span id="price-max-val">$2,000</span>
                    </div>
                </div>
                
                <div class="h-px w-full bg-white/5"></div>
                
                <div class="space-y-4">
                    <h3 class="font-label-caps text-label-caps text-on-surface-variant tracking-widest">Availability</h3>
                    <label class="flex items-center space-x-3 cursor-pointer group">
                        <div class="relative flex items-center justify-center w-5 h-5 border border-primary bg-primary/10 rounded transition-colors group-hover:bg-primary/20">
                            <span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">check</span>
                        </div>
                        <span class="font-body-md text-body-md text-on-surface">In Stock</span>
                    </label>
                    <label class="flex items-center space-x-3 cursor-pointer group">
                        <div class="relative flex items-center justify-center w-5 h-5 border border-white/20 bg-transparent rounded transition-colors group-hover:bg-white/5">
                        </div>
                        <span class="font-body-md text-body-md text-on-surface-variant">Pre-order</span>
                    </label>
                </div>
                
                <button class="mt-2 text-sm text-on-surface-variant hover:text-primary transition-colors font-label-caps text-label-caps tracking-widest" id="clear-filters">
                    Clear All Filters
                </button>
            </div>
        </div>
    </aside>

    <!-- Product Grid -->
    <div class="flex-1 w-full">
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end border-b border-white/5 pb-4 gap-4">
            <div>
                <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight">All Products</h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl">Discover our complete collection across multiple categories</p>
                <?php if (isset($error_message)): ?>
                <p class="font-body-md text-sm text-red-400 mt-2">⚠️ <?php echo htmlspecialchars($error_message); ?></p>
                <?php endif; ?>
                <?php if (!empty($products)): ?>
                <p class="font-body-md text-sm text-on-surface-variant mt-1">Showing <?php echo count($products); ?> products</p>
                <?php endif; ?>
            </div>
            <div class="flex items-center gap-4 text-on-surface-variant font-label-caps text-label-caps w-full md:w-auto justify-between md:justify-end">
                <button class="hidden lg:flex text-primary items-center gap-1 hover:text-primary-container transition-colors" id="toggle-filters-desktop">
                    <span class="material-symbols-outlined text-sm">tune</span> Filters
                </button>
                <div class="flex items-center gap-2">
                    <span>Sort by:</span>
                    <button class="text-primary flex items-center gap-1 hover:text-primary-container transition-colors" id="sort-button">
                        Relevance <span class="material-symbols-outlined text-sm">keyboard_arrow_down</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="product-grid">

            <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
            <?php 
                $variations = getProductVariations($product['id']);
                $product_image = getProductImage($product['id']);
                $variation_types = array_unique(array_column($variations, 'variation_type'));
                // FIX: Use category_name from the query result or get category name
                $category_name = !empty($product['category_name']) ? $product['category_name'] : 'Uncategorized';
            ?>
            <article class="product-card rounded-xl overflow-hidden flex flex-col transition-all duration-300" data-category="<?php echo strtolower($category_name); ?>" data-price="<?php echo $product['price']; ?>" data-id="<?php echo $product['id']; ?>" onclick="window.location.href='product-details.php?id=<?php echo $product['id']; ?>'">
                <div class="relative overflow-hidden bg-surface-container-high/50 h-48">
                    <img src="<?php echo htmlspecialchars($product_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-full object-cover product-img group-hover:scale-105 transition-transform duration-500">
                    <?php if ($product['discount_percent'] > 0): ?>
                    <div class="absolute top-3 left-3">
                        <span class="inline-block px-3 py-1 bg-green-500/20 backdrop-blur-md border border-green-500/30 text-green-400 font-label-caps text-label-caps rounded-full text-xs">-<?php echo $product['discount_percent']; ?>%</span>
                    </div>
                    <?php endif; ?>
                    <?php if ($product['is_featured']): ?>
                    <div class="absolute top-3 right-3">
                        <span class="inline-block px-3 py-1 bg-primary/20 backdrop-blur-md border border-primary/30 text-primary font-label-caps text-label-caps rounded-full text-xs">Featured</span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1 text-sm"><?php echo htmlspecialchars($product['name']); ?></h3>
                    
                    <?php if (!empty($variation_types)): ?>
                    <div class="flex flex-wrap gap-1 mb-2">
                        <?php foreach ($variation_types as $type): ?>
                        <span class="variation-badge"><?php echo htmlspecialchars($type); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex items-center gap-2 mb-1">
                        <span class="material-symbols-outlined text-sm text-yellow-400">autorenew</span>
                        <span class="font-body-md text-body-md text-on-surface-variant text-xs">Reorder rate <?php echo rand(38, 48); ?>%</span>
                    </div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-headline-sm text-headline-sm text-primary text-sm">$<?php echo number_format($product['price'], 2); ?></span>
                        <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                        <span class="text-xs text-on-surface-variant line-through">$<?php echo number_format($product['original_price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-on-surface-variant">
                        <span>MOQ: 1 unit</span>
                        <span><?php echo number_format($product['sold_count'] ?? rand(100, 100000)); ?> sold</span>
                    </div>
                    <div class="flex items-center gap-3 mt-2 pt-2 border-t border-white/5">
                        <span class="flex items-center gap-1 text-green-400 text-xs">
                            <span class="material-symbols-outlined text-[14px] text-green-400">verified</span>
                            Verified
                        </span>
                        <span class="text-on-surface-variant text-xs"><?php echo rand(1, 5); ?> yrs</span>
                        <span class="text-on-surface-variant text-xs">PK</span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-span-3 text-center py-12 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl mb-4">inventory_2</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">No products found</h3>
                <p>Please import the database first. Run the SQL file in phpMyAdmin.</p>
                <p class="text-xs text-on-surface-variant/60 mt-4">Check: database/lumina_db.sql</p>
                <?php if (isset($error_message)): ?>
                <p class="text-xs text-red-400 mt-2">Error: <?php echo htmlspecialchars($error_message); ?></p>
                <?php endif; ?>
                <a href="admin/login.php" class="inline-block mt-4 px-6 py-2 bg-primary/10 border border-primary text-primary rounded-lg hover:bg-primary/20 transition-colors">
                    Go to Admin Panel
                </a>
            </div>
            <?php endif; ?>

        </div>

        <!-- Load More -->
        <?php if (!empty($products) && count($products) >= 20): ?>
        <div class="mt-12 flex justify-center" id="infinite-scroll-trigger">
            <button class="relative overflow-hidden group px-8 py-4 bg-surface-container-high/50 backdrop-blur-md border border-white/10 rounded-full font-label-caps text-label-caps text-on-surface transition-all duration-300 hover:border-primary/50 hover:shadow-[0_0_20px_rgba(0,240,255,0.2)]" id="load-more-btn">
                <span class="relative z-10 group-hover:text-primary transition-colors duration-300 flex items-center gap-2">
                    <span id="load-more-text">Load More Products</span>
                    <span class="material-symbols-outlined animate-spin hidden" id="loading-spinner">progress_activity</span>
                </span>
                <div class="absolute inset-0 bg-primary/10 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out rounded-full z-0"></div>
            </button>
        </div>
        <?php endif; ?>
    </div>
</main>

<!-- Footer -->
<footer class="relative w-full py-12 px-margin-mobile md:px-margin-desktop bg-surface-container-lowest dark:bg-black border-t border-white/10 mt-auto z-10">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-bento-gap max-w-container-max mx-auto">
        <div class="col-span-1 md:col-span-2 space-y-4">
            <div class="font-headline-md text-headline-md text-on-surface">LUMINA</div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xs">Pioneering the intersection of luxury craftsmanship and next-generation products.</p>
        </div>
        <div class="col-span-1 flex flex-col space-y-4">
            <h4 class="font-label-caps text-label-caps text-on-surface tracking-widest mb-2">Legal</h4>
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Privacy Policy</a>
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Terms of Service</a>
        </div>
        <div class="col-span-1 flex flex-col space-y-4">
            <h4 class="font-label-caps text-label-caps text-on-surface tracking-widest mb-2">Support</h4>
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Shipping Info</a>
            <a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors">Contact Us</a>
        </div>
    </div>
    <div class="max-w-container-max mx-auto mt-12 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="font-label-caps text-label-caps text-on-surface-variant text-[10px]">© 2024 LUMINA Digital Craftsmanship. All rights reserved.</p>
        <div class="flex space-x-4 text-on-surface-variant">
            <span class="material-symbols-outlined hover:text-primary cursor-pointer transition-colors text-sm">public</span>
            <span class="material-symbols-outlined hover:text-primary cursor-pointer transition-colors text-sm">share</span>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Category Filters
        var filterTags = document.querySelectorAll('.filter-tag');
        var activeCategory = 'all';
        var allProducts = document.querySelectorAll('#product-grid .product-card');

        filterTags.forEach(function(tag) {
            tag.addEventListener('click', function() {
                filterTags.forEach(function(t) {
                    t.classList.remove('active', 'bg-primary/20', 'border-primary', 'text-primary');
                    t.classList.add('bg-white/5', 'border-white/10', 'text-on-surface');
                });
                tag.classList.remove('bg-white/5', 'border-white/10', 'text-on-surface');
                tag.classList.add('active', 'bg-primary/20', 'border-primary', 'text-primary');
                activeCategory = tag.dataset.category;
                filterProducts();
            });
        });

        function filterProducts() {
            allProducts.forEach(function(product) {
                var category = product.dataset.category || '';
                var categoryMatch = activeCategory === 'all' || category === activeCategory;
                product.style.display = categoryMatch ? 'flex' : 'none';
            });
        }

        // Price Slider
        var minThumb = document.getElementById('slider-thumb-min');
        var maxThumb = document.getElementById('slider-thumb-max');
        var track = document.getElementById('slider-track');
        var slider = document.getElementById('price-slider');
        var minVal = document.getElementById('price-min-val');
        var maxVal = document.getElementById('price-max-val');
        
        var isDraggingMin = false;
        var isDraggingMax = false;
        var maxPrice = 2000;

        minThumb.addEventListener('mousedown', function() { isDraggingMin = true; });
        maxThumb.addEventListener('mousedown', function() { isDraggingMax = true; });
        
        document.addEventListener('mousemove', function(e) {
            if (isDraggingMin || isDraggingMax) {
                var rect = slider.getBoundingClientRect();
                var percent = ((e.clientX - rect.left) / rect.width) * 100;
                percent = Math.max(0, Math.min(100, percent));
                
                var minPercent = parseFloat(minThumb.style.left) || 10;
                var maxPercent = parseFloat(maxThumb.style.left) || 76;

                if (isDraggingMin && percent < maxPercent - 5) {
                    minThumb.style.left = percent + '%';
                    track.style.left = percent + '%';
                    minVal.textContent = '$' + Math.round((percent / 100) * maxPrice);
                }
                
                if (isDraggingMax && percent > minPercent + 5) {
                    maxThumb.style.left = percent + '%';
                    track.style.right = (100 - percent) + '%';
                    maxVal.textContent = '$' + Math.round((percent / 100) * maxPrice);
                }
            }
        });
        
        document.addEventListener('mouseup', function() {
            isDraggingMin = false;
            isDraggingMax = false;
        });

        // Toggle Filters (Mobile)
        var toggleBtn = document.getElementById('toggle-filters-desktop');
        var filterSidebar = document.getElementById('filter-sidebar');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                filterSidebar.classList.toggle('hidden');
                filterSidebar.classList.toggle('block');
            });
        }

        // Load More
        var loadMoreBtn = document.getElementById('load-more-btn');
        var spinner = document.getElementById('loading-spinner');
        var loadText = document.getElementById('load-more-text');
        var offset = 20;
        var isFetching = false;

        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', fetchMoreProducts);
        }

        async function fetchMoreProducts() {
            if (isFetching) return;
            isFetching = true;
            spinner.classList.remove('hidden');
            loadText.textContent = 'Loading...';

            try {
                await new Promise(function(resolve) { setTimeout(resolve, 1000); });
                var grid = document.getElementById('product-grid');
                var cards = grid.querySelectorAll('.product-card');
                
                if (cards.length >= 30) {
                    loadText.textContent = 'All Products Loaded';
                    loadMoreBtn.disabled = true;
                    loadMoreBtn.style.opacity = '0.5';
                    loadMoreBtn.style.cursor = 'default';
                } else {
                    // In real implementation, AJAX call to load more products
                    // For now, show a message
                    showToast('All products loaded!', 'success');
                    loadText.textContent = 'All Products Loaded';
                    loadMoreBtn.disabled = true;
                    loadMoreBtn.style.opacity = '0.5';
                    loadMoreBtn.style.cursor = 'default';
                }
            } catch (error) {
                console.error('Failed to load products', error);
            } finally {
                isFetching = false;
                spinner.classList.add('hidden');
                if (!loadMoreBtn.disabled) {
                    loadText.textContent = 'Load More Products';
                }
            }
        }

        function showToast(message, type) {
            var toast = document.createElement('div');
            toast.textContent = message;
            toast.style.cssText = `
                position: fixed;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                background: rgba(0, 240, 255, 0.15);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(0, 240, 255, 0.3);
                color: #dbfcff;
                padding: 12px 28px;
                border-radius: 60px;
                font-weight: 500;
                z-index: 1000;
                box-shadow: 0 5px 30px rgba(0, 0, 0, 0.5);
                opacity: 0;
                transition: all 0.3s ease;
            `;
            document.body.appendChild(toast);
            
            setTimeout(function() {
                toast.style.opacity = '1';
                toast.style.transform = 'translateX(-50%) translateY(0)';
            }, 100);
            
            setTimeout(function() {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(20px)';
                setTimeout(function() {
                    toast.remove();
                }, 300);
            }, 2500);
        }
    });
</script>

</body>
</html>