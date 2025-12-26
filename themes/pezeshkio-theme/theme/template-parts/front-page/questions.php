<?php
$questions = get_field('question');
if ($questions):
    foreach ($questions as $index => $question):
        $bgColor = $question['background_color'];
        $textColor = $bgColor == 'secondary' ? 'white' : 'secondary';
        $buttonTextColor = $bgColor == 'secondary' ? 'secondary' : 'white';
        ?>
        <section
                class="bg-<?= $bgColor == 'secondary' ? 'secondary' : 'white'; ?> text-<?= $textColor; ?>">
            <div class="container relative max-lg:px-1 overflow-hidden text-center py-12">
                <h3 class="text-center font-bold text-3xl lg:text-4xl"><?= $question['title'] ?? ''; ?></h3>
                <article
                        class="text-lg text-<?= $textColor; ?>/70 my-6 text-center">
                    <?= $question['content'] ?? ''; ?>
                </article>
                <?php
                $perPage = $question['per_page'] ?? '3';
                $row = $question['row'] ?? '3';
                $order = $question['order'] ?? 'desc';
                $term = $question['question'];
                $term_url = get_term_link($term);
                ?>
                <div class="relative">
                    <div class="swiper post-slider w-10/12 lg:w-11/12 mx-auto" data-index="<?= $index; ?>"
                         data-perfix="question"
                         data-perpage="<?= $row ?? '3'; ?>"
                         data-autoplay="15000">
                        <div class="swiper-wrapper pb-12 group">
                            <?php
                            $args = array(
                                'post_type' => 'questions',
                                'posts_per_page' => $perPage,
                                'orderby' => 'date',
                                'order' => $order,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => $question['question']->taxonomy,
                                        'field' => 'term_id',
                                        'terms' => $question['question']->term_id,
                                    ),
                                ),
                            );
                            $selected = new WP_Query($args);
                            while ($selected->have_posts()) : $selected->the_post(); ?>
                                <article
                                        class="swiper-slide flex flex-col h-auto justify-start border border-white/20 items-center rounded-3xl min-h-[300px]">
                                    <div class="bg-secondary w-full indent-8 text-white text-sm lg:text-base p-5 min-h-[150px] pb-10 text-center rounded-3xl">
                                        <svg width="18" height="18" fill="currentColor"
                                             class="bi absolute top-4 rounded-full bg-white/20 box-content p-1 start-5 bi-person-raised-hand"
                                             viewBox="0 0 16 16">
                                            <path d="M6 6.207v9.043a.75.75 0 0 0 1.5 0V10.5a.5.5 0 0 1 1 0v4.75a.75.75 0 0 0 1.5 0v-8.5a.25.25 0 1 1 .5 0v2.5a.75.75 0 0 0 1.5 0V6.5a3 3 0 0 0-3-3H6.236a1 1 0 0 1-.447-.106l-.33-.165A.83.83 0 0 1 5 2.488V.75a.75.75 0 0 0-1.5 0v2.083c0 .715.404 1.37 1.044 1.689L5.5 5c.32.32.5.754.5 1.207"/>
                                            <path d="M8 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3"/>
                                        </svg>
                                        <?php the_content(); ?>
                                    </div>
                                    <?php $answers = get_field('doctor_answers');
                                    foreach ($answers as $answer): ?>
                                        <span class="-translate-y-1/2 mb-[-70px] text-secondary flex items-center gap-x-2 bg-warning p-3 text-xs rounded-xl">
                                        <svg width="16" height="16" fill="currentColor"
                                             class="bi bi-lightbulb-fill bg-secondary/10  box-content p-1 rounded-full"
                                             viewBox="0 0 16 16">
                                            <path d="M2 6a6 6 0 1 1 10.174 4.31c-.203.196-.359.4-.453.619l-.762 1.769A.5.5 0 0 1 10.5 13h-5a.5.5 0 0 1-.46-.302l-.761-1.77a2 2 0 0 0-.453-.618A5.98 5.98 0 0 1 2 6m3 8.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1l-.224.447a1 1 0 0 1-.894.553H6.618a1 1 0 0 1-.894-.553L5.5 15a.5.5 0 0 1-.5-.5"/>
                                        </svg>
                                    <?= $answer['doctors_name']; ?></span>
                                        <span class="p-5 pt-16 text-secondary text-sm rounded-b-3xl bg-gray-100 z-[-1] duration-500 overflow-y-scroll"><?= $answer['doctors_answer']; ?></span>
                                    <?php endforeach; ?>

                                </article>
                            <?php endwhile;
                            ?>
                        </div>
                        <?php $svgSize = '28';
                        $arrowClass = 'absolute p-0.5 lg:p-2 top-1/2 shadow -translate-y-1/2 z-[5] hover:brightness-150 rounded-xl lg:rounded-2xl';
                        ?>
                    </div>
                            <div class="bg-<?= $bgColor == 'secondary' ? 'white' : 'secondary'; ?>  text-<?= $buttonTextColor; ?> start-0 question-next-<?= $index; ?> <?= $arrowClass; ?>">
                                <svg width="<?= $svgSize; ?>" height="<?= $svgSize; ?>" fill="currentColor"
                                     class="bi bi-chevron-right"
                                     viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                          d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                                </svg>
                            </div>
                            <div class="bg-<?= $bgColor == 'secondary' ? 'white' : 'secondary'; ?> text-<?= $buttonTextColor; ?> end-0  question-prev-<?= $index; ?> <?= $arrowClass; ?>">
                                <svg width="<?= $svgSize; ?>" height="<?= $svgSize; ?>" fill="currentColor"
                                     class="bi bi-chevron-left"
                                     viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                          d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/>
                                </svg>
                            </div>

                    <!--            <a class="bg-secondary w-fit text-white px-8 lg:px-12 mx-auto lg:py-3 py-2 lg:text-xl hover:brightness-150 hover:scale-110 transition-all rounded-xl"-->
                    <!--               href="--><?php //= $term_url ?? '';
                    ?><!--">مشاهده بیشتر</a>-->
                </div>
            </div>
        </section>
    <?php
    endforeach;
    wp_reset_postdata();
endif; ?>