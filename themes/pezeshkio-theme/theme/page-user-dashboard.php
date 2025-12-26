<?php
/* Template Name: User Dashboard */

get_header();

// Redirect if not logged in
if (!is_user_logged_in()) {
    wp_redirect(wp_login_url());
    exit;
}

$current_user = wp_get_current_user();
$user_id = $current_user->ID;
$logout_url = wp_logout_url(home_url('/'));

?>

<div x-data="{ tab: 'profile' }" class="container flex max-lg:flex-col items-start my-20">
<?php
$navClass = 'px-4 py-2 max-lg:w-fit flex-grow border border-secondary text-secondary rounded-xl';
?>
    <!-- Tab Navigation -->
    <nav class="flex lg:flex-col mb-4 max-lg:flex-wrap justify-start lg:basis-1/4 w-full gap-2 px-5 lg:px-16 lg:sticky top-24">
        <button :class="{ 'bg-secondary text-white': tab === 'profile' }" @click="tab = 'profile'"
                class="<?= $navClass ?>">حساب کاربری
        </button>
        <button :class="{ 'bg-secondary text-white': tab === 'questions' }" @click="tab = 'questions'"
                class="<?= $navClass ?>">سوالات من
        </button>
        <a class="bg-error hover:bg-error/40 text-white py-2 px-4 rounded-xl w-full flex items-center justify-center gap-3"
           href="<?= esc_url($logout_url); ?>">
            <i class="ri-shut-down-line"></i> خروج از حساب کاربری
        </a>
    </nav>
    <div class="lg:basis-3/4 w-full lg:min-h-[50vh]">
        <!-- Profile Tab -->
        <div x-show="tab === 'profile'">
            <!-- Email Update Form -->
            <form id="change_credentials_form" class="w-full mx-auto mt-8">
                <div class="mb-4">
                    <label for="new_email" class="block text-gray-700">
                        ایمیل:
                    </label>
                    <input type="email" class="form-input mt-1 block w-full border-secondary/10 rounded-2xl" id="new_email" name="new_email" placeholder="<?php echo esc_attr($current_user->user_email); ?>">
                </div>
                <div class="mb-4">
                    <label for="new_firstname" class="block text-gray-700">نام جدید</label>
                    <input type="text" class="form-input mt-1 block w-full border-secondary/10 rounded-2xl" id="new_firstname" name="new_firstname" placeholder="<?php echo esc_attr($current_user->first_name); ?>">
                </div>
                <div class="mb-4">
                    <label for="new_lastname" class="block text-gray-700">نام خانوادگی جدید</label>
                    <input type="text" class="form-input mt-1 block w-full border-secondary/10 rounded-2xl" id="new_lastname" name="new_lastname" placeholder="<?php echo esc_attr($current_user->last_name); ?>">
                </div>
                <div class="mb-4">
                    <label for="new_password" class="block text-gray-700">رمز عبور جدید</label>
                    <input type="password" class="form-input mt-1 block w-full border-secondary/10 rounded-2xl" id="new_password" name="new_password">
                </div>
                <div class="mb-4">
                    <label for="confirm_new_password" class="block text-gray-700">تکرار رمز عبور جدید</label>
                    <input type="password" class="form-input mt-1 block w-full border-secondary/10 rounded-2xl" id="confirm_new_password" name="confirm_new_password">
                </div>
                <button type="submit" class="bg-secondary hover:bg-secondary/40 text-white w-full mb-10 py-2 px-4 rounded-2xl">
                    به روزرسانی
                </button>
            </form>
        </div>

        <!-- Questions Tab -->
        <div x-show="tab === 'questions'">
            <?php
            $questions = new WP_Query(array(
                'post_type' => 'questions',
                'author' => $user_id,
                'posts_per_page' => -1
            ));

            if ($questions->have_posts()) {
                echo '<div class="grid grid-cols-1 gap-4">';
                while ($questions->have_posts()) {
                    $questions->the_post();
                    $question_id = get_the_ID();
                    ?>
                    <div class="p-5 bg-white rounded-3xl border border-secondary/10">
                        <?php
                        if ($question_id) {
                            $author_id = get_post_field('post_author', $question_id); // Get the author ID of the post

                            if ($author_id) {
                                $author_data = get_userdata($author_id); // Get user data based on the author ID

                                if ($author_data) {
                                    $first_name = $author_data->first_name; // Get first name
                                    $last_name = $author_data->last_name; // Get last name
                                    $display_name = $author_data->display_name; // Get display name ?>
                                    <div class="flex border-b-secondary/10 border-b pb-3 gap-3">
                                        <div class="rounded-full bg-secondary p-2 flex justify-center h-10 w-10 items-center">
                                            <i class="ri-user-line text-xl leading-none text-white"></i>
                                        </div>
                                        <div class="flex flex-col items-start justify-center">
                                       <span>
                                            <?= $first_name . ' ' . $last_name; ?>
                                       </span>
                                            <span class="text-sm">
                                            <?php echo get_the_date(); ?>
                                    </span>
                                        </div>
                                    </div>
                                <?php }
                            }
                        }
                        ?>

                        <div class="inline-flex items-center justify-between w-full mt-4">
                            <?php the_content(); ?>

                        </div>
                        <?php
                        if (have_rows('doctor_answers', $question_id)) { ?>
                            <div class="mt-4 p-2 bg-secondary/10 rounded-xl">
                                <ul class="list-none list-inside text-sm">

                                    <?php while (have_rows('doctor_answers', $question_id)) {
                                        the_row();
                                        $doctors_name = get_sub_field('doctors_name');
                                        $doctors_answer = get_sub_field('doctors_answer'); ?>
                                        <li class=" w-full pb-2 mb-2">
                                            <div class="inline-flex gap-2 items-start">
                                                <span class="text-secondary/40">پاسخ از</span> <?= esc_html($doctors_name) ?>
                                            </div>
                                            <div class="flex flex-col gap-2 items-start mt-3">
                                                <div class="text-secondary">
                                                    <?= esc_html($doctors_answer) ?>
                                                </div>
                                            </div>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </div>
                        <?php } ?>
                    </div>

                    <?php
                }
                echo '</div>'; // Close grid container

            } ?>
        </div>
    </div>
</div>

<?php
get_footer();
?>
