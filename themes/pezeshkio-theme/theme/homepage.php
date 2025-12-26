<?php /* Template Name: Home */
get_header();
if (have_posts()) {
    the_post();

   get_template_part('template-parts/front-page/hero');
   get_template_part('template-parts/front-page/about-us');
    get_template_part('template-parts/front-page/post-loop');
    get_template_part('template-parts/front-page/questions');
}
get_footer();
