<?php
/**
 * Site Footer Template
 *
 * This template defines the footer section of the website.
 * Features:
 * - Copyright information
 * - Mobile menu toggle functionality
 * - Closing HTML tags for the page
 */
?>
<footer>
    <!-- Copyright section -->
    <div class="copyright">
        <p>&copy; 2024 musicOnline.com. All rights reserved.</p>
    </div>
</footer>

<!-- Mobile menu toggle script -->
<script>
    // Add click event listener to the mobile menu toggle button
    document.getElementById('menu-toggle').addEventListener('click', function() {
        // Toggle the visibility of navigation links
        document.querySelector('.nav-links').classList.toggle('active');
        
        // Toggle the visibility of the hamburger menu overlay
        document.querySelector('.ham-cover').classList.toggle('active');
        
        // Prevent body scrolling when the mobile menu is active
        document.querySelector('body').classList.toggle('no-scroll');
    });
</script>
</body>
</html>
