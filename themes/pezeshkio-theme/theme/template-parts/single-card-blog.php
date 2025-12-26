<a href="<?php the_permalink(); ?>" class="<?= $args['class'] ?? ''; ?> block rounded-3xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-500">
    <div>
        <img class="w-full" src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php the_title(); ?>">
        <div class="px-6 py-4 flex flex-col">
            <div class="font-bold text-secondary line-clamp-2 min-h-[50px] lg:text-lg"><?php the_title(); ?></div>
            <?php $svgSize = '16'; ?>
            <div class="flex gap-2 text-secondary/60 my-2 text-xs">
                <span class="flex gap-x-2">
                    <svg width="<?= $svgSize ?>" height="<?= $svgSize ?>"  fill="currentColor" class="bi bi-calendar-check-fill" viewBox="0 0 16 16">
                      <path d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14V5H0v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2m-5.146-5.146-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708.708"/>
                    </svg>
                    <?= shamsi_date('d F, Y', get_the_modified_time('U')); ?>
                </span>
                -
                <span class="flex gap-x-2">
                    <svg width="<?= $svgSize ?>" height="<?= $svgSize ?>" fill="currentColor" class="bi bi-stopwatch-fill" viewBox="0 0 16 16">
                        <path d="M6.5 0a.5.5 0 0 0 0 1H7v1.07A7.001 7.001 0 0 0 8 16a7 7 0 0 0 5.29-11.584l.013-.012.354-.354.353.354a.5.5 0 1 0 .707-.707l-1.414-1.415a.5.5 0 1 0-.707.707l.354.354-.354.354-.012.012A6.97 6.97 0 0 0 9 2.071V1h.5a.5.5 0 0 0 0-1zm2 5.6V9a.5.5 0 0 1-.5.5H4.5a.5.5 0 0 1 0-1h3V5.6a.5.5 0 1 1 1 0"/>
                    </svg>
                    <span class="font-bold text-secondary-90"><?= do_shortcode('[reading_time]') ?></span>
                    <span>دقیقه</span>
                </span>
            </div>
            <p class="text-gray-700 line-clamp-2 <?= $args['contentClass'] ?? 'text-base' ?> text-justify">
                <?= has_excerpt() ? wp_trim_words(get_the_excerpt(), 20, '...') : wp_trim_words(get_the_content(), 20, '...'); ?>
            </p>
            <button class="inline-flex items-center gap-1 bg-secondary ms-auto text-white px-4 py-1 text-base lg:text-sm rounded-lg hover:brightness-150 transform hover:scale-105 transition duration-300 mt-3">
                بیشتر
                <i class="ri-arrow-left-line"></i>
            </button>
        </div>
    </div>
</a>