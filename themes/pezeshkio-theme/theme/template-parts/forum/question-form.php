<?php
if (is_user_logged_in()) {
    $current_user = wp_get_current_user();
    if (in_array('patient', (array)$current_user->roles)) { ?>
        <form id="question-submission-form" method="post"
              class=" mx-auto ">
            <div class="mb-4">
                <label for="question_title" class="block text-gray-700 text-sm font-bold mb-2"> </label>
                <input type="text" placeholder="عنوان سوال" id="question_title" name="question_title" required
                       class="shadow border border-opacity-10 border-black appearance-none w-full border-secondary/10 rounded-2xl py-2 px-3 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-1">
                <label for="question_content" class="block text-gray-700 text-sm font-bold mb-2"></label>
                <textarea id="question_content" placeholder="متن سوال" name="question_content" required
                          class="shadow border border-opacity-10 border-black appearance-none w-full border-secondary/10 rounded-2xl py-2 px-3 mb-3 leading-tight focus:outline-none focus:shadow-outline"
                          rows="4"></textarea>
            </div>
<!--            <div class="mb-4">-->
<!--                <label for="question_category" class="block text-secondary/70 text-sm font-bold mb-2">دسته‌بندی</label>-->
<!--                <select name="question_category" id="question_category" class="border rounded-2xl w-full py-2 px-3 border-secondary/10 leading-tight focus:outline-none focus:shadow-outline text-end">-->
<!--                    --><?php
//                    $categories = get_categories(array(
//                        'taxonomy' => 'question_category', // Replace with your custom taxonomy if necessary
//                        'hide_empty' => false,
//                    ));
//                    foreach ($categories as $category) {
//                        echo '<option value="' . esc_attr($category->term_id) . '">' . esc_html($category->name) . '</option>';
//                    }
//                    ?>
<!--                </select>-->
<!--            </div>-->
<!--            <div class="border-red-300 border p-2 rounded-lg w-full mt-5 text-error inline-flex justify-between items-center text-sm">-->
<!--                سوال شما پس از بررسی کارشناسان ما نمایش داده خواهد شد-->
<!--                <i class="ri-error-warning-line text-xl leading-none"></i>-->
<!--            </div>-->
            <div class="flex items-center justify-between w-full mt-2">
                <input type="submit" value="ارسال"
                       class="bg-secondary hover:bg-secondary/70 transition-all duration-300 text-white py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline cursor-pointer w-full">
            </div>


            <?php wp_nonce_field('submit_question', 'question_nonce'); ?>
        </form>
    <?php }
} else { ?>
        <div class="flex flex-col justify-center items-center p-5 gap-5">
            برای ثبت سوال اول باید وارد بشی
            <div>
                <a class="w-full px-4 py-2 bg-secondary text-white rounded-2xl hover:bg-secondary/40 transition-all duration-300 cursor-pointer text-center" href="<?= esc_url(home_url('/registration-and-login/')); ?>">
                    ورود
                </a>
            </div>
        </div>

<?php }