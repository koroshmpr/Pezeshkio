<?php get_header();

$posts_per_page = get_option('posts_per_page');
$current_user = wp_get_current_user();
?>

    <div x-data="loadMoreQuestions()">
        <div id="questions-container" class="grid lg:grid-cols-2 gap-4">
            <?php
            $args = array(
                'post_type'      => 'questions',
                'post_status'    => 'publish',
                'paged'          => 1, // Start from the first page
                'posts_per_page' => $posts_per_page,
            );

            $questions_query = new WP_Query($args);

            if ($questions_query->have_posts()) {
                while ($questions_query->have_posts()) {
                    $questions_query->the_post();
                    $question_id = get_the_ID();
                    get_template_part('template-parts/question-card', null, ['question_id' => $question_id, 'current_user' => $current_user]);
                }
            }
            wp_reset_postdata();
            ?>
        </div>
        <!-- Load More Button -->
        <button
                x-show="hasMore"
                @click="loadMore()"
                :disabled="loading"
                class="bg-secondary hover:brightness-150 text-white py-2 px-4 rounded-xl cursor-pointer transition-all duration-300 mt-4 w-fit mx-auto justify-center items-center flex gap-x-3">
            <span x-show="loading" class="animate-spin rounded-full w-4 h-4 border-2 border-white border-t-transparent"></span>
            <span x-show="!loading">بارگذاری بیشتر</span>
            <span x-show="loading">در حال بارگذاری...</span>
        </button>
    </div>

    <script>
        function loadMoreQuestions() {
            return {
                page: 2, // Next page to load
                hasMore: true, // Controls button visibility
                loading: false, // Controls loader visibility

                loadMore() {
                    this.loading = true; // Show loader

                    let container = document.getElementById('questions-container');

                    fetch(`<?php echo admin_url('admin-ajax.php'); ?>?action=load_more_questions&page=${this.page}`)
                        .then(response => response.text())
                        .then(data => {
                            if (data.trim() === '') {
                                this.hasMore = false; // Hide button if no more posts
                            } else {
                                container.insertAdjacentHTML('beforeend', data);
                                this.page++;
                            }
                        })
                        .finally(() => {
                            this.loading = false; // Hide loader
                        });
                }
            }
        }
    </script>

<?php get_footer(); ?>