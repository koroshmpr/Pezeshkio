<?php
$posts = get_field('posts');
if ($posts):
    foreach ($posts as $index => $post):
        $bgColor = $post['background_color'];
        $textColor = $bgColor == 'secondary' ? 'white' : 'secondary';
        $buttonTextColor = $bgColor == 'secondary' ? 'secondary' : 'white';
        ?>
        <section
                class="bg-<?= $bgColor ?? ''; ?> text-<?= $textColor; ?> py-12">
            <div class="container max-lg:px-1 relative text-center">
                <h3 class="text-center font-bold text-3xl lg:text-4xl"><?= $post['title'] ?? ''; ?></h3>
                <article
                        class="text-lg text-<?= $bgColor == 'secondary' ? 'white' : 'secondary'; ?>/70  my-6 text-center">
                    <?= $post['content'] ?? ''; ?>
                </article>
                <?php
                $perPage = $post['per_page'] ?? '3';
                $row = $post['row'] ?? '3';
                $order = $post['order'] ?? 'desc';
                $term = $post['posts'];
                $term_url = get_term_link($term);
                ?>
                <div class="relative">
                    <div class="swiper post-slider w-10/12 lg:w-11/12 mx-auto" data-index="<?= $index; ?>" data-perfix="post"
                         data-perpage="<?= $row ?? '3'; ?>" data-autoplay="<?= rand(2000, 5000); ?>">
                        <div class="swiper-wrapper pb-12 group">
                            <?php
                            $args = array(
                                'post_type' => 'post',
                                'posts_per_page' => $perPage,
                                'orderby' => 'rand',
                                'order' => $order,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => $post['posts']->taxonomy,
                                        'field' => 'term_id',
                                        'terms' => $post['posts']->term_id,
                                    ),
                                ),
                            );
                            $selected = new WP_Query($args);
                            while ($selected->have_posts()) : $selected->the_post();
                                $args = array(
                                    'class' => 'swiper-slide h-full bg-white group-hover:scale-95 group-hover:opacity-60 hover:!opacity-100 hover:!scale-100',
                                    'contentClass' => 'text-sm lg:text-base'
                                );
                                ?>
                                <?php get_template_part('template-parts/single-card-blog', null, $args); ?>
                            <?php endwhile;
                            ?>
                        </div>
                        <?php $svgSize = '28';
                        $arrowClass = 'absolute p-0.5 lg:p-2 top-1/2 shadow -translate-y-1/2 z-[5] hover:brightness-150 rounded-xl lg:rounded-2xl';
                        ?>
                    </div>
                    <div class="bg-<?= $bgColor == 'secondary' ? 'white' : 'secondary'; ?> text-<?= $buttonTextColor; ?> start-0 post-next-<?= $index; ?> <?= $arrowClass; ?>">
                        <svg width="<?= $svgSize; ?>" height="<?= $svgSize; ?>" fill="currentColor"
                             class="bi bi-chevron-right"
                             viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                  d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                        </svg>
                    </div>
                    <div class="bg-<?= $bgColor == 'secondary' ? 'white' : 'secondary'; ?> text-<?= $buttonTextColor; ?> end-0 post-prev-<?= $index; ?>  <?= $arrowClass; ?>">
                        <svg width="<?= $svgSize; ?>" height="<?= $svgSize; ?>" fill="currentColor"
                             class="bi bi-chevron-left"
                             viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                  d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/>
                        </svg>
                    </div>
                </div>
                <a class="bg-<?= $bgColor == 'secondary' ? 'white' : 'secondary'; ?> text-<?= $buttonTextColor; ?> w-fit px-8 lg:px-12 mx-auto lg:py-3 py-2 lg:text-xl hover:brightness-150 hover:scale-110 transition-all rounded-xl"
                   href="<?= $term_url ?? ''; ?>">مشاهده بیشتر</a>
            </div>
        </section>
    <?php
    endforeach;
    wp_reset_postdata();
endif; ?>

