</div>
<?php
$parents = ly_get_parent_competitions();

if (!empty($parents)): ?>
    <div class="competitions-marquee">
        <div class="marquee-track">
            <?php foreach ($parents as $comp): ?>
                <a class="competition-item <?php echo esc_attr($comp['slug']); ?>" href="<?php echo esc_url($comp['permalink']); ?>">
                    <?php if (!empty($comp['logo'])): ?>
                        <img src="<?php echo esc_url($comp['logo']); ?>" alt="<?php echo esc_attr($comp['name']); ?>" loading="lazy">
                    <?php endif; ?>
                    <?php echo esc_html($comp['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>




<?php do_action('display_footer'); ?>
<?php wp_footer(); ?>
</body>

</html>