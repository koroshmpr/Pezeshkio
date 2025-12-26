<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the `#content` element and all content thereafter.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package academy
 */

?>
</main><!-- #content -->
<?php if(!is_page_template('registration-login.php')){ get_template_part('template-parts/layout/footer-content');} ?>
<?php get_template_part('template-parts/modal'); ?>
<?php get_template_part('template-parts/global/backToTop'); ?>
<?php wp_footer(); ?>
</body>
</html>
