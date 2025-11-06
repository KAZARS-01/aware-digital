    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                <a href="#"><i class="fab fa-github"></i></a>
            </div>
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php echo __('All rights reserved.', 'awario-digital'); ?> | <?php echo __('Designed with', 'awario-digital'); ?> <i class="fas fa-heart" style="color: var(--accent-color);"></i> <?php echo __('by', 'awario-digital'); ?> <?php bloginfo('name'); ?></p>
        </div>
    </footer>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/15551234567" target="_blank" class="whatsapp-button">
        <i class="fab fa-whatsapp"></i>
    </a>

    <?php wp_footer(); ?>
</body>
</html>