<?php
/* Template Name: Registration and Login */
get_header();
$login = get_field("login", 'option');
?>

<section class="lg:flex h-screen overflow-hidden">
    <div x-data="{ tab: 'login' }" data-aos="fade-down" data-aos-delay="200"
         class="lg:w-1/3 overflow-y-scroll max-h-[90vh] lg:max-h-[100vh] flex flex-col absolute top-12 z-[2] bg-white inset-x-0 w-11/12 mx-auto lg:pt-20 p-6 rounded-xl lg:px-16">
        <?php
        $args = array(
            'size' => '150',
            'class' => 'justify-center mb-6 hover:brightness-150 hover:scale-110 transition-all',
            'height' => '50',
            'logoSize' => 'w-16'
        );
        get_template_part('template-parts/global/logo', null, $args); ?>
        <!-- Tab Navigation -->
        <nav class="flex justify-center w-fit mx-auto gap-x-2 p-1 rounded-xl">
            <button :class="{ 'bg-secondary text-white': tab === 'login', 'bg-white text-secondary': tab !== 'login' }"
                    @click="tab = 'login'"
                    class="px-8 py-2 border border-secondary shadow text-secondary rounded-xl">ورود
            </button>
            <button :class="{ 'bg-secondary text-white': tab === 'registration', 'bg-white text-secondary': tab !== 'registration' }"
                    @click="tab = 'registration'"
                    class="px-8 py-2 border border-secondary shadow text-secondary rounded-xl">ثبت‌نام
            </button>
        </nav>

        <!-- Profile Tab -->
        <div x-show="tab === 'login'">
            <?php
            if ($login === 'otp') :
                get_template_part('template-parts/userForms/otp/login');
            else :
                get_template_part('template-parts/userForms/login-form');
            endif; ?>
        </div>

        <!-- Questions Tab -->
        <div x-show="tab === 'registration'">
            <?php
            if ($login === 'otp') :
                get_template_part('template-parts/userForms/otp/register');
            else :
                get_template_part('template-parts/userForms/registration-form');
            endif; ?>
        </div>
        <a class="bg-secondary text-white mx-auto rounded-xl hover:bg-secondary/90 transition-colors px-4 py-2"
           href="<?= home_url(); ?>">بازگشت</a>
    </div>
    <div data-aos="zoom-out"
         class="w-full bg-secondary relative max-lg:h-[100vh]">
        <div class="inset-0 bg-black/90 absolute"></div>
        <?php
        // Get the post ID
        $post_id = get_the_ID();
        // Get the featured image ID
        $featured_image_id = get_post_thumbnail_id($post_id);
        // Get the full-size image URL
        $image_url = wp_get_attachment_image_src($featured_image_id, 'full');
        // Check if the image URL is available
        if ($image_url) { ?>
            <img class="object-cover h-full"
                 src="<?php echo $image_url[0]; ?>" alt="<?= the_title(); ?>"
                 title="<?= the_title(); ?>">
        <?php } ?>
    </div>
</section>

<?php
get_footer();

?>


