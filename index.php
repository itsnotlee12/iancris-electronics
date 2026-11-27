<?php
session_start();
$page_title = "Home";
require_once 'includes/header.php';
require_once 'includes/nav.php';

// Get pending orders count if user is logged in
$pending_orders = 0;
if (isset($_SESSION['user_id'])) {
    require_once 'config/database.php';
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND status IN ('pending', 'confirmed', 'scheduled')");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $pending_orders = $row['count'];
}
?>

<style>
    /* Only apply overflow hidden on home page */
    body.home-page {
        overflow: hidden;
        height: 100vh;
    }
    
    .hero-background {
        background-image: url('uploads/images/Home - Herosection.png');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        z-index: 1;
    }
    
    .gradient-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to right, 
            rgba(255, 255, 255, 0.98) 0%, 
            rgba(255, 255, 255, 0.95) 15%, 
            rgba(255, 255, 255, 0.7) 40%,
            rgba(255, 255, 255, 0.3) 60%,
            rgba(255, 255, 255, 0) 100%);
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-slide-up {
        animation: slideUp 1s ease-out forwards;
    }
    
    .animate-delay-1 {
        opacity: 0;
        animation-delay: 0.2s;
    }
    
    .animate-delay-2 {
        opacity: 0;
        animation-delay: 0.4s;
    }
    
    .animate-delay-3 {
        opacity: 0;
        animation-delay: 0.6s;
    }
    
    /* Ensure navbar is above hero */
    nav#main-nav {
        position: fixed;
        z-index: 50;
    }
    
    /* Hero content positioning */
    .hero-content {
        position: relative;
        z-index: 10;
        height: 100vh;
        display: flex;
        align-items: center;
    }
</style>

<script>
    // Add home-page class to body
    document.body.classList.add('home-page');
</script>

<!-- Hero Section -->
<section class="hero-background">
    <!-- White Gradient Overlay -->
    <div class="gradient-overlay"></div>
    
    <!-- Hero Content -->
    <div class="hero-content max-w-7xl mx-auto px-4 sm:px-8">
        <div class="max-w-2xl">
            <h1 class="text-2xl sm:text-xl md:text-6xl font-extrabold leading-tight mb-6">
                <span class="text-blue-600 block italic animate-slide-up" style="font-style: italic;">YOUR SAFETY</span>
                <span class="text-black block animate-slide-up animate-delay-1">OUR TECHNOLOGY</span>
            </h1>
            
            <p class="text-lg sm:text-xl text-gray-700 italic font-medium mb-10 animate-slide-up animate-delay-2">
                Reliable CCTV and IT solutions for homes, offices, and businesses.
            </p>
            
            <a href="pages/products.php" class="inline-block bg-transparent text-black px-8 py-4 rounded-full font-bold uppercase text-sm border-2 border-black hover:bg-black hover:text-white transition shadow-lg animate-slide-up animate-delay-3">
                SHOP NOW
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/chatbot.php'; ?>

<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
    
    // Update cart count on page load
    function updateCartCount() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        
        const cartBadge = document.getElementById('cart-count');
        if (cartBadge && totalItems > 0) {
            cartBadge.textContent = totalItems;
            cartBadge.classList.remove('hidden');
        }
    }
    
    document.addEventListener('DOMContentLoaded', updateCartCount);
</script>

<!-- No footer on index page -->
</body>
</html>