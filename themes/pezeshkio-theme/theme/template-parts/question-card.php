<?php
if (!function_exists('display_question_card')) {
    function display_question_card($question_id, $current_user) {
        ?>
        <div class="p-5 bg-white rounded-3xl border border-secondary/10">
            <?php
            $author_id = get_post_field('post_author', $question_id);
            if ($author_id) {
                $author_data = get_userdata($author_id);
                if ($author_data) {
                    $first_name = $author_data->first_name;
                    $last_name = $author_data->last_name;
                    $display_name = $author_data->display_name;
                    $first_name_initial = mb_substr($first_name, 0, 1, "UTF-8") . '.';
                    $last_name_initial = mb_substr($last_name, 0, 1, "UTF-8") . '.';
                    ?>
                    <div class="flex border-b-secondary/10 border-b pb-3 gap-3">
                        <div class="rounded-full bg-secondary p-2 flex justify-center h-10 w-10 items-center">
                            <i class="ri-user-line text-xl leading-none text-white"></i>
                        </div>
                        <div class="flex flex-col items-start justify-center">
                            <?php
                            if (in_array('administrator', (array)$current_user->roles) || in_array('doctor', (array)$current_user->roles)) { ?>
                                <span>
                                    <?= $first_name . ' ' . $last_name; ?> پرسیده:
                                </span>
                            <?php } else { ?>
                                <span>
                                    <?= $first_name; ?>
                                </span>
                            <?php } ?>
                            <span class="text-sm text-secondary/30">
                                <?= shamsi_date('d F, Y', get_the_time('U')); ?>
                            </span>
                        </div>
                    </div>
                <?php }
            }
            ?>

            <div class="inline-flex items-center justify-between w-full mt-4">
                <?php the_content(); ?>
            </div>
            <?php if (in_array('doctor', (array)$current_user->roles)) { ?>
                <form method="post" class="mt-4">
                    <input type="hidden" name="question_id" value="<?php echo get_the_ID(); ?>">
                    <textarea name="doctor_answer" placeholder="متن پاسخ" rows="4"
                              class="w-full p-2 border border-secondary/10 rounded-xl focus:outline-none"
                              required></textarea>
                    <input type="submit" name="submit_answer" value="ثبت پاسخ"
                           class="bg-secondary hover:bg-secondary/40 text-white w-full py-2 px-4 rounded-xl cursor-pointer transition-all duration-300 hover:text-secondary mt-4 focus:outline-none">
                    <?php wp_nonce_field('submit_answer_' . get_the_ID(), 'doctor_answer_nonce'); ?>
                </form>
            <?php } ?>

            <?php
            if (have_rows('doctor_answers', $question_id)) { ?>
                <div class="mt-4 p-2 bg-primary rounded-xl">
                    <ul class="list-none list-inside text-sm">
                        <?php while (have_rows('doctor_answers', $question_id)) {
                            the_row();
                            $doctors_name = get_sub_field('doctors_name');
                            $doctors_answer = get_sub_field('doctors_answer'); ?>
                            <li class="w-full mb-2">
                                <div class="inline-flex gap-2 items-start">
                                    <span class="text-secondary/40">پاسخ از</span> <?= esc_html($doctors_name) ?>
                                </div>
                                <div class="flex flex-col gap-2 items-start mt-1">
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
}

if (isset($args)) {
    $question_id = $args['question_id'];
    $current_user = $args['current_user'];
    display_question_card($question_id, $current_user);
}
?>
