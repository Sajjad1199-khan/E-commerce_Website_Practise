<?php
// ============================================================
// Common Header - AMZEEN LLC
// ============================================================
session_start();
require_once 'config/database.php';

// Get cart count for logged in user
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $cart_count = getCartCount($_SESSION['user_id']);
}

// Check if current page is admin page
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin_page = strpos($current_page, 'admin') !== false || strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'AMZEEN LLC - Digital Craftsmanship'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container-low": "#1c1b1b",
                        "tertiary-fixed": "#ffe179",
                        "surface-bright": "#3a3939",
                        "on-primary-fixed": "#002022",
                        "on-error": "#690005",
                        "tertiary": "#fff5de",
                        "on-surface-variant": "#b9cacb",
                        "on-error-container": "#ffdad6",
                        "on-secondary-container": "#ddcdff",
                        "outline": "#849495",
                        "error-container": "#93000a",
                        "on-tertiary-fixed-variant": "#554500",
                        "surface-variant": "#353534",
                        "on-tertiary": "#3b2f00",
                        "on-secondary-fixed": "#23005b",
                        "surface-container-lowest": "#0e0e0e",
                        "secondary-container": "#7000ff",
                        "on-background": "#e5e2e1",
                        "tertiary-fixed-dim": "#eac324",
                        "on-tertiary-container": "#715d00",
                        "surface": "#131313",
                        "background": "#131313",
                        "inverse-surface": "#e5e2e1",
                        "outline-variant": "#3b494b",
                        "surface-dim": "#131313",
                        "primary-fixed-dim": "#00dbe9",
                        "primary-container": "#00f0ff",
                        "inverse-on-surface": "#313030",
                        "on-primary": "#00363a",
                        "error": "#ffb4ab",
                        "secondary-fixed": "#e9ddff",
                        "on-surface": "#e5e2e1",
                        "on-secondary-fixed-variant": "#5700c9",
                        "on-primary-fixed-variant": "#004f54",
                        "inverse-primary": "#006970",
                        "surface-container-highest": "#353534",
                        "surface-container-high": "#2a2a2a",
                        "primary": "#dbfcff",
                        "on-secondary": "#3c0090",
                        "secondary-fixed-dim": "#d1bcff",
                        "on-tertiary-fixed": "#231b00",
                        "surface-tint": "#00dbe9",
                        "on-primary-container": "#006970",
                        "tertiary-container": "#fed639",
                        "surface-container": "#201f1f",
                        "secondary": "#d1bcff",
                        "primary-fixed": "#7df4ff"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "margin-desktop": "64px",
                        "gutter": "24px",
                        "container-max": "1440px",
                        "bento-gap": "16px",
                        "margin-mobile": "20px",
                        "base": "8px"
                    },
                    fontFamily: {
                        "display-lg": ["Montserrat"],
                        "body-lg": ["Inter"],
                        "label-caps": ["Inter"],
                        "headline-sm": ["Montserrat"],
                        "headline-md": ["Montserrat"],
                        "display-lg-mobile": ["Montserrat"],
                        "body-md": ["Inter"]
                    },
                    fontSize: {
                        "display-lg": ["64px", { "lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-lg": ["18px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "label-caps": ["12px", { "lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "600" }],
                        "headline-sm": ["24px", { "lineHeight": "1.4", "fontWeight": "600" }],
                        "headline-md": ["32px", { "lineHeight": "1.3", "fontWeight": "600" }],
                        "display-lg-mobile": ["40px", { "lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "body-md": ["16px", { "lineHeight": "1.6", "fontWeight": "400" }]
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel{background:rgba(255,255,255,.05);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.1)}
        .glass-panel-hover:hover{background:rgba(255,255,255,.08);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.2)}
        .glow-btn{box-shadow:0 0 30px rgba(0,240,255,.3);transition:all .3s ease}
        .glow-btn:hover{box-shadow:0 0 40px rgba(0,240,255,.5);transform:translateY(-2px)}
        .fade-in-up{opacity:0;transform:translateY(20px);transition:opacity .8s ease-out,transform .8s ease-out}
        .fade-in-up.visible{opacity:1;transform:translateY(0)}
        .hero-bg{background:radial-gradient(ellipse at center,#1a2a2a 0,#0a0f0f 100%)}
        .product-card{transition:all .3s ease;cursor:pointer}
        .product-card:hover{border-color:rgba(0,219,233,.4);box-shadow:0 0 40px rgba(0,240,255,.1);transform:translateY(-4px)}
        .product-img{width:100%;height:100%;object-fit:cover}
        .star-filled{color:#fbbf24}
        .star-empty{color:#4b5563}
        .variation-badge{display:inline-block;padding:2px 10px;border-radius:9999px;font-size:9px;background:rgba(0,240,255,.08);border:1px solid rgba(0,240,255,.15);color:#dbfcff;margin-right:4px;margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em}
        @media(max-width:768px){.px-margin-desktop{padding-left:20px;padding-right:20px}}
        .transition-transform{transition:transform .3s ease}
        /* Floating Labels */
        .floating-label-group { position: relative; }
        .floating-label-group input,
        .floating-label-group textarea {
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(132, 148, 149, 0.5);
            padding: 24px 0 8px 0;
            width: 100%;
            transition: all 0.3s ease;
            outline: none;
            color: #e5e2e1;
            font-size: 16px;
        }
        .floating-label-group input:focus,
        .floating-label-group textarea:focus {
            border-bottom-color: #00dbe9;
            box-shadow: 0 1px 0 0 #00dbe9;
        }
        .floating-label-group label {
            position: absolute;
            top: 24px;
            left: 0;
            pointer-events: none;
            transition: all 0.3s ease;
            color: #849495;
        }
        .floating-label-group input:focus ~ label,
        .floating-label-group input:not(:placeholder-shown) ~ label,
        .floating-label-group textarea:focus ~ label,
        .floating-label-group textarea:not(:placeholder-shown) ~ label {
            top: 0;
            font-size: 12px;
            color: #00dbe9;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen font-body-md antialiased overflow-x-hidden selection:bg-primary-container selection:text-on-primary-container">

<!-- Navbar -->
<nav class="fixed top-0 w-full bg-white/5 dark:bg-white/5 backdrop-blur-xl border-b border-white/10 shadow-[0_0_30px_rgba(0,219,233,0.1)] flex justify-between items-center px-margin-desktop py-4 z-50">
    <a href="index.php" class="font-display-lg text-display-lg md:font-display-lg-mobile md:text-display-lg-mobile tracking-tighter text-primary dark:text-primary">AMZEEN LLC</a>
    
    <div class="hidden md:flex gap-8 items-center font-body-md text-body-md">
        <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        $nav_links = [
            'index.php' => 'Home',
            'shop.php' => 'Shop',
            'about.php' => 'About',
            'contact.php' => 'Contact'
        ];
        foreach ($nav_links as $page => $label) {
            $is_active = $current_page === $page;
            $classes = $is_active 
                ? 'text-primary border-b-2 border-primary pb-1' 
                : 'text-on-surface-variant hover:text-primary transition-colors hover:bg-white/10 px-3 py-2 rounded-md active:scale-95 transition-transform duration-300';
            echo "<a href=\"$page\" class=\"$classes\">$label</a>";
        }
        ?>
    </div>
    
    <div class="flex gap-4 items-center text-primary dark:text-primary">
        <!-- Cart icon - Hidden on cart.php -->
        <!-- <?php if (basename($_SERVER['PHP_SELF']) !== 'cart.php'): ?>
        <a href="cart.php" class="hover:bg-white/10 p-2 rounded-full transition-all duration-300 active:scale-95 relative">
            <span class="material-symbols-outlined">shopping_cart</span>
            <?php if ($cart_count > 0): ?>
            <span class="absolute -top-1 -right-1 bg-primary text-black text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
            <?php endif; ?>
        </a>
        <?php endif; ?> -->
        
        <!-- Admin Panel Link - ONLY SHOW ON ADMIN PAGES -->
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && $is_admin_page): ?>
        <a href="admin/dashboard.php" class="hover:bg-white/10 p-2 rounded-full transition-all duration-300 active:scale-95" title="Admin Panel">
            <span class="material-symbols-outlined">admin_panel_settings</span>
        </a>
        <?php endif; ?>
        
        <!-- Auth Links -->
        <?php if (isset($_SESSION['user_id']) || isset($_SESSION['admin_logged_in'])): ?>
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
            <a href="admin/logout.php" class="hover:bg-white/10 p-2 rounded-full transition-all duration-300 active:scale-95" title="Logout">
                <span class="material-symbols-outlined">logout</span>
            </a>
            <?php else: ?>
            <a href="logout.php" class="hover:bg-white/10 p-2 rounded-full transition-all duration-300 active:scale-95" title="Logout">
                <span class="material-symbols-outlined">logout</span>
            </a>
            <?php endif; ?>
        <?php else: ?>
        <a href="admin/login.php" class="hover:bg-white/10 p-2 rounded-full transition-all duration-300 active:scale-95" title="Login">
            <span class="material-symbols-outlined">account_circle</span>
        </a>
        <?php endif; ?>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fade in animation for all fade-in-up elements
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