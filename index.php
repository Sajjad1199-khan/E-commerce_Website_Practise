<?php
// index.php - LUMINA
// Home page with database integration
$page_title = 'Lumina - Digital Craftsmanship';
require_once 'includes/header.php';

// Get featured products from database
$featured_products = getFeaturedProducts(4);
$categories = getAllCategories();
?>

<main class="relative z-10 px-margin-desktop md:px-margin-mobile py-24 flex flex-col gap-32">

    <!-- Hero Section -->
    <header class="relative min-h-screen flex items-center justify-center pt-24 px-margin-desktop md:px-margin-mobile overflow-hidden -mt-24 -mx-6 md:-mx-12">
        <div class="absolute inset-0 z-0 opacity-90 hero-bg"></div>
        <div class="absolute inset-0 z-0 opacity-30">
            <div class="w-full h-full bg-cover bg-center" style="background: radial-gradient(circle at 70% 30%, rgba(0,219,233,0.1) 0%, transparent 60%);"></div>
        </div>
        <div class="relative z-10 text-center max-w-4xl mx-auto flex flex-col items-center gap-8 fade-in-up">
            <h1 class="font-display-lg text-display-lg text-primary tracking-tighter">Digital Craftsmanship.</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">Experience the intersection of high-end design and futuristic utility. Precision engineering for the modern digital native.</p>
            <a href="shop.php" class="inline-flex items-center justify-center bg-primary-container text-on-primary-container font-label-caps text-label-caps uppercase tracking-widest px-8 py-4 rounded-DEFAULT glow-btn mt-4">
                Explore Collection
            </a>
        </div>
    </header>

    <!-- Featured Products Section -->
    <section class="max-w-[1440px] mx-auto w-full">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Featured Products</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">Handpicked premium products with multiple variations</p>
            </div>
            <a href="shop.php" class="text-primary hover:text-primary-fixed-dim transition-colors font-label-caps text-label-caps flex items-center gap-2">
                View All <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <?php if (!empty($featured_products)): ?>
            <?php foreach ($featured_products as $product): ?>
            <?php 
                $variations = getProductVariations($product['id']);
                $product_image = getProductImage($product['id']);
                $variation_types = array_unique(array_column($variations, 'variation_type'));
                // FIX: Get category name
                $category_name = !empty($product['category_name']) ? $product['category_name'] : 'Uncategorized';
            ?>
            <div class="glass-panel glass-panel-hover rounded-xl overflow-hidden group product-card transition-all duration-300" onclick="window.location.href='product-details.php?id=<?php echo $product['id']; ?>'">
                <div class="aspect-square bg-surface-container relative overflow-hidden">
                    <img src="<?php echo htmlspecialchars($product_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://via.placeholder.com/400x400?text=No+Image'">
                    <?php if ($product['discount_percent'] > 0): ?>
                    <div class="absolute top-4 right-4 bg-primary/20 backdrop-blur-md px-3 py-1 rounded-full border border-primary/30">
                        <span class="font-label-caps text-label-caps text-primary text-xs">-<?php echo $product['discount_percent']; ?>%</span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="p-5">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-headline-sm text-headline-sm text-on-surface text-sm"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <span class="font-body-md text-body-md text-primary font-bold text-sm">$<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant text-xs"><?php echo htmlspecialchars(substr($product['description'] ?? '', 0, 60)) . '...'; ?></p>
                    
                    <?php if (!empty($variation_types)): ?>
                    <div class="flex flex-wrap gap-1 mt-2">
                        <?php foreach ($variation_types as $type): ?>
                        <span class="variation-badge text-[8px]"><?php echo htmlspecialchars($type); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex items-center gap-2 mt-2">
                        <span class="material-symbols-outlined text-sm text-yellow-400">autorenew</span>
                        <span class="font-body-md text-body-md text-on-surface-variant text-xs">Reorder rate <?php echo rand(38, 48); ?>%</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <span class="font-label-caps text-label-caps text-on-surface-variant text-[10px] uppercase tracking-widest"><?php echo htmlspecialchars($category_name); ?></span>
                        <button class="h-8 w-8 rounded-full bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-on-surface hover:bg-primary hover:text-black hover:border-primary transition-all duration-300 add-to-cart" onclick="event.stopPropagation();">
                            <span class="material-symbols-outlined text-sm">add</span>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-span-4 text-center py-12 text-on-surface-variant">
                <span class="material-symbols-outlined text-6xl mb-4">inventory_2</span>
                <p class="text-lg font-medium">No featured products found.</p>
                <p class="text-sm mt-2">Add products in the admin panel and mark them as featured.</p>
                <a href="admin/add-product.php" class="inline-block mt-4 text-primary-fixed-dim hover:underline">Add Product →</a>
            </div>
            <?php endif; ?>

        </div>
    </section>

    <!-- Categories Section -->
    <section class="max-w-[1440px] mx-auto w-full" id="collection">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-bento-gap auto-rows-[300px]">
            <?php 
            $category_images = [
                'Kitchen' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800&h=400&fit=crop',
                'Sports' => 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?w=400&h=400&fit=crop',
                'Home' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400&h=400&fit=crop',
                'Car' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&h=400&fit=crop'
            ];
            $i = 0;
            foreach ($categories as $category): 
                if ($i >= 4) break;
                $img = isset($category_images[$category['name']]) ? $category_images[$category['name']] : 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&h=400&fit=crop';
                $span = $i == 0 || $i == 3 ? 8 : 4;
                $delay = $i * 100;
            ?>
            <div class="md:col-span-<?php echo $span; ?> glass-panel glass-panel-hover rounded-xl p-8 flex flex-col justify-end relative overflow-hidden group fade-in-up" style="transition-delay: <?php echo $delay; ?>ms">
                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" onerror="this.src='https://via.placeholder.com/800x400?text=Category'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                <div class="relative z-10">
                    <?php if ($i == 0): ?>
                    <div class="inline-block px-4 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 font-label-caps text-label-caps mb-4 text-primary">Category</div>
                    <?php endif; ?>
                    <h2 class="font-headline-md text-headline-md text-white"><?php echo htmlspecialchars($category['name']); ?></h2>
                </div>
            </div>
            <?php $i++; endforeach; ?>
        </div>
    </section>

    <!-- Featured Artifact -->
    <section class="max-w-[1440px] mx-auto w-full fade-in-up">
        <div class="glass-panel rounded-xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">
            <div class="p-12 flex flex-col justify-center gap-8 relative z-10">
                <div class="inline-block px-4 py-1 rounded-full bg-primary/10 border border-primary/30 font-label-caps text-label-caps text-primary self-start">Featured Artifact</div>
                <h2 class="font-display-lg text-display-lg tracking-tighter">Synapse V-Pro</h2>
                <p class="font-body-lg text-body-lg text-on-surface-variant">The pinnacle of cognitive enhancement hardware. Featuring unparalleled zero-latency neural bridging and a chassis milled from a single block of aerospace-grade obsidian polymer.</p>
                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="border-l border-white/10 pl-4">
                        <div class="font-label-caps text-label-caps text-on-surface-variant mb-1">Latency</div>
                        <div class="font-headline-sm text-headline-sm text-primary">0.02ms</div>
                    </div>
                    <div class="border-l border-white/10 pl-4">
                        <div class="font-label-caps text-label-caps text-on-surface-variant mb-1">Architecture</div>
                        <div class="font-headline-sm text-headline-sm text-primary">Quantum-Core</div>
                    </div>
                </div>
                <a href="product-details.php?id=1" class="mt-8 self-start bg-transparent border border-primary text-primary px-8 py-3 rounded-DEFAULT hover:bg-primary/10 transition-colors duration-300 font-label-caps text-label-caps tracking-widest uppercase">
                    View Specifications
                </a>
            </div>
            <div class="relative h-[400px] lg:h-auto border-l border-white/10 bg-black/50 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?w=800&h=600&fit=crop" alt="Synapse V-Pro" class="w-full h-full object-cover opacity-80" onerror="this.src='https://via.placeholder.com/800x600?text=Synapse+V-Pro'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
            </div>
        </div>
    </section>
</main>

<!-- Footer -->
<footer class="bg-surface dark:bg-surface border-t border-white/10 w-full mt-24">
    <div class="flex flex-col md:flex-row justify-between items-center px-margin-desktop py-12 gap-gutter w-full max-w-[1440px] mx-auto">
        <div class="font-display-lg text-display-lg text-primary md:text-headline-md font-headline-md tracking-tighter">LUMINA</div>
        <div class="flex flex-wrap justify-center gap-6 font-label-caps text-label-caps">
            <a href="shop.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">Shop</a>
            <a href="about.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">About</a>
            <a href="cart.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">Cart</a>
            <a href="contact.php" class="text-on-surface-variant hover:text-primary transition-colors duration-200 uppercase tracking-widest">Contact</a>
        </div>
        <div class="font-label-caps text-label-caps text-on-surface-variant/50 text-center md:text-right">
            &copy; 2024 LUMINA DIGITAL CRAFTSMANSHIP. ALL RIGHTS RESERVED.
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fade in animation
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in-up').forEach(function(el) {
            observer.observe(el);
        });

        // Add to cart
        document.querySelectorAll('.add-to-cart').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var original = this.innerHTML;
                this.innerHTML = '<span class="material-symbols-outlined text-sm">check</span>';
                this.classList.add('bg-primary', 'text-black', 'border-primary');
                setTimeout(function() {
                    this.innerHTML = original;
                    this.classList.remove('bg-primary', 'text-black', 'border-primary');
                }.bind(this), 1500);
            });
        });
    });
</script>

</body>
</html>