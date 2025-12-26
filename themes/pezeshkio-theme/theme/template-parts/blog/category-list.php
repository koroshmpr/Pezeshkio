<?php
// Ensure arguments are extracted correctly
$taxonomy = $args['taxonomy'] ?? 'category';

// Fetch terms dynamically based on taxonomy
$terms = get_terms([
    'taxonomy'   => $taxonomy,
    'orderby'    => 'name',
    'hide_empty' => true,
    'post_per_page' -1,
    'parent'     => 0, // For hierarchical taxonomies, this gets top-level terms
]);

$current_term_id = 0;
$i = 0;

// Detect current term in archive pages
if (is_tax($taxonomy)) {
    $term = get_queried_object();
    if ($term) {
        $current_term_id = $term->term_id;
    }
}
?>
<section class="swiper post-slider my-4 bg-secondary/5 border shadow-sm p-2 lg:p-4 rounded-3xl"
         data-autoplay="2000"
         data-perpage="<?= get_field('category_row', 'option') ?? '3'; ?>"
         data-mobile="<?= get_field('category_row_Mobile', 'option') ?? '1.2'; ?>">
    <div class="swiper-wrapper">
        <?php
        if (!empty($terms) && !is_wp_error($terms)): ?>
            <?php foreach ($terms as $term):
                // Get ACF field for term thumbnail
                $thumbnail = get_field('thumbnail', "{$taxonomy}_{$term->term_id}");
                $thumbnail_url = is_array($thumbnail) ? $thumbnail['url'] : (is_numeric($thumbnail) ? wp_get_attachment_url($thumbnail) : $thumbnail);

                // Fallback: get term meta thumbnail
                if (!$thumbnail_url) {
                    $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
                    $thumbnail_url = wp_get_attachment_url($thumbnail_id);
                }

                // Highlight current taxonomy term
                $term_class = 'border border-gray-300';
                if ($term->term_id === $current_term_id) {
                    $term_class = 'border-4 border-green-500';
                }
                ?>
                <a class="swiper-slide relative rounded-3xl overflow-hidden"
                   href="<?= esc_url(get_term_link($term, $taxonomy)); ?>"
                   data-aos="fade-left"
                   data-aos-duration="<?= $i; ?>00">
                    <?php if ($thumbnail_url): ?>
                        <img class="w-full h-full object-cover rounded-xl <?= $term_class; ?>"
                             src="<?= esc_url($thumbnail_url); ?>"
                             alt="<?= esc_attr($term->name); ?>">
                    <?php endif; ?>
                    <h6 class="absolute inset-0 bg-secondary/75 lg:bg-secondary/50 lg:hover:bg-secondary/80 text-white/60 lg:hover:text-3xl flex items-center justify-center transition-all hover:text-white font-bold text-center text-lg lg:text-2xl">
                        <?= esc_html($term->name); ?>
                    </h6>
                </a>
                <?php
                $i += 2;
            endforeach; ?>
        <?php endif; ?>
    </div>
</section>