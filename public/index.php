<?php
/**
 * Home Page
 *
 * Features:
 * - An "About Us" section introducing musicOnline.com.
 * - Animated vinyl record display for visual appeal.
 * - Highlights service benefits and provides navigation buttons for browsing and selling vinyl records.
 */

// Include necessary configurations and templates
include 'config/dbConfig.php';
include 'includes/header.php';
?>

<main class="home">
    <!-- Main grid layout -->
    <div class="home__grid">
        <!-- Row 1: Vinyl animation on the left, about section on the right -->
        <div class="home__vinylAnimation">
            <!-- Rotating vinyl record animation -->
            <div class="vinylDisc"></div>
        </div>

        <div class="home__aboutSection">
            <h2 class="home__title">About Us</h2>
            <p class="home__text">
                musicOnline.com is a vibrant online destination that celebrates the timeless allure of vinyl records. 
                Founded in 2024, our mission is to connect music enthusiasts, collectors, and sellers from around the world.
            </p>
        </div>

        <!-- Row 2: Benefits section with navigation buttons -->
        <div class="home__benefitsSection">
            <h2 class="home__title">Service Benefits</h2>
            <p class="home__text">
                At musicOnline.com, we're dedicated to delivering a seamless and rewarding experience for vinyl lovers.
                Discover rare finds, share your collection, or sell your records with ease.
            </p>

            <div class="home__buttons">
                <a href="<?= ROOT_DIR ?>vinyl" class="homeBtn">
                    <span>Browse Vinyl</span>
                </a>
                <a href="<?= ROOT_DIR ?>login" class="homeBtn">
                    <span>Sell Your Vinyl</span>
                </a>
            </div>
        </div>
    </div> <!-- .home__grid -->
</main>

<?php
// Include footer template
include 'includes/footer.php';
?>
