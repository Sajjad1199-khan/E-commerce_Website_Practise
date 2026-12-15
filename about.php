<?php
// About - LUMINA
// A futuristic, dark-themed about page showcasing the brand's story and team.
$page_title = 'About - LUMINA';
require_once 'includes/header.php';
?>

<main class="pt-32 pb-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto flex flex-col space-y-32">

    <!-- Hero Section -->
    <section class="relative min-h-[614px] flex flex-col justify-center items-center text-center fade-in-up">
        <div class="absolute inset-0 z-[-1] opacity-20 hero-bg blur-3xl"></div>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-surface mb-6 max-w-4xl leading-tight">
            Engineering <span class="text-primary">Digital</span> Brilliance
        </h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
            LUMINA exists at the intersection of artisanal craftsmanship and futuristic innovation. We build artifacts for the modern digital elite.
        </p>
    </section>

    <!-- Our Story Section -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-gutter items-center fade-in-up">
        <div class="order-2 md:order-1 relative rounded-xl overflow-hidden glass-panel aspect-square md:aspect-auto md:h-full min-h-[400px]">
            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&h=600&fit=crop" alt="Our Story" class="w-full h-full object-cover opacity-70">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent"></div>
        </div>
        <div class="order-1 md:order-2 space-y-6 md:pl-12">
            <div class="font-label-caps text-label-caps text-primary tracking-widest uppercase">Our Story</div>
            <h2 class="font-headline-md text-headline-md text-on-surface">Forged in Light and Logic</h2>
            <div class="space-y-4 font-body-md text-body-md text-on-surface-variant">
                <p>
                    Born from a desire to transcend the ordinary, LUMINA was founded by a collective of designers and engineers who viewed technology not merely as a tool, but as an aesthetic medium.
                </p>
                <p>
                    Our journey began in a dimly lit studio, experimenting with light refraction and code. Today, we deliver uncompromising quality, ensuring every interaction feels deliberate, polished, and profoundly advanced.
                </p>
            </div>
        </div>
    </section>

    <!-- Core Tenets -->
    <section class="space-y-12 fade-in-up">
        <div class="text-center space-y-4">
            <h2 class="font-headline-md text-headline-md text-on-surface">Core Tenets</h2>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mx-auto">The principles that govern our design architecture.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-bento-gap">
            <div class="glass-panel rounded-xl p-8 flex flex-col space-y-6 hover:bg-white/10 transition-all duration-300 group">
                <div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center group-hover:shadow-[0_0_30px_rgba(0,240,255,0.3)] transition-all duration-300">
                    <span class="material-symbols-outlined text-primary text-2xl">precision_manufacturing</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Craftsmanship</h3>
                <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                    Obsessive attention to the smallest pixel. We treat digital interfaces with the same reverence a watchmaker gives to a mechanical movement.
                </p>
            </div>
            <div class="glass-panel rounded-xl p-8 flex flex-col space-y-6 hover:bg-white/10 transition-all duration-300 group">
                <div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center group-hover:shadow-[0_0_30px_rgba(0,240,255,0.3)] transition-all duration-300">
                    <span class="material-symbols-outlined text-primary text-2xl">lightbulb</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Innovation</h3>
                <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                    Pushing beyond established paradigms. We don't follow trends; we engineer the aesthetics of tomorrow through rigorous experimentation.
                </p>
            </div>
            <div class="glass-panel rounded-xl p-8 flex flex-col space-y-6 hover:bg-white/10 transition-all duration-300 group">
                <div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center group-hover:shadow-[0_0_30px_rgba(0,240,255,0.3)] transition-all duration-300">
                    <span class="material-symbols-outlined text-primary text-2xl">eco</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface">Sustainability</h3>
                <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                    Efficient code, durable design. We build systems designed to last, minimizing digital waste and maximizing performance longevity.
                </p>
            </div>
        </div>
    </section>

    <!-- The Architects -->
    <section class="space-y-12 fade-in-up">
        <div class="flex flex-col md:flex-row justify-between items-end border-b border-white/10 pb-6">
            <div>
                <h2 class="font-headline-md text-headline-md text-on-surface">The Architects</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">The minds behind the interface.</p>
            </div>
            <button class="mt-6 md:mt-0 px-6 py-3 rounded-full border border-primary text-primary font-label-caps text-label-caps hover:bg-primary hover:text-background transition-all duration-300 hover:glow-btn">
                Join the Collective
            </button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-bento-gap">
            <div class="glass-panel rounded-xl overflow-hidden group">
                <div class="aspect-[4/5] relative">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=500&fit=crop" alt="Elara Vance" class="w-full h-full object-cover opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h4 class="font-headline-sm text-headline-sm text-on-surface">Elara Vance</h4>
                        <p class="font-label-caps text-label-caps text-primary mt-1">Founder & Lead Designer</p>
                    </div>
                </div>
            </div>
            <div class="glass-panel rounded-xl overflow-hidden group">
                <div class="aspect-[4/5] relative">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=500&fit=crop" alt="Julian Thorne" class="w-full h-full object-cover opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h4 class="font-headline-sm text-headline-sm text-on-surface">Julian Thorne</h4>
                        <p class="font-label-caps text-label-caps text-primary mt-1">Chief Technologist</p>
                    </div>
                </div>
            </div>
            <div class="glass-panel rounded-xl overflow-hidden group">
                <div class="aspect-[4/5] relative">
                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=500&fit=crop" alt="Maya Lin" class="w-full h-full object-cover opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h4 class="font-headline-sm text-headline-sm text-on-surface">Maya Lin</h4>
                        <p class="font-label-caps text-label-caps text-primary mt-1">Head of Product</p>
                    </div>
                </div>
            </div>
            <div class="glass-panel rounded-xl overflow-hidden group">
                <div class="aspect-[4/5] relative">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=400&h=500&fit=crop" alt="Kaelen Ren" class="w-full h-full object-cover opacity-80">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <h4 class="font-headline-sm text-headline-sm text-on-surface">Kaelen Ren</h4>
                        <p class="font-label-caps text-label-caps text-primary mt-1">Visual Director</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- Footer -->
<footer class="bg-surface dark:bg-surface border-t border-white/10 w-full mt-24">
    <div class="flex flex-col md:flex-row justify-between items-center px-margin-desktop py-12 gap-gutter w-full max-w-container-max mx-auto">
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
    });
</script>

</body>
</html>
