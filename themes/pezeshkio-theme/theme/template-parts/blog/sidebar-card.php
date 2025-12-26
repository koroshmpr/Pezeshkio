<a href="<?php the_permalink(); ?>"
   class="flex gap-4 mb-4 p-1 border hover:border-secondary/10 rounded-2xl items-center transition-all text-secondary hover:bg-secondary/5">
    <img class="w-20 transition-all aspect-square object-cover rounded-xl"
         src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'); ?>"
         alt="<?php the_title(); ?>">
    <div class="flex-grow p-2 ps-0 font-semibold flex flex-col gap-y-1">
        <p class="text-wrap"><?php the_title(); ?></p>
        <span class="text-gray-400 text-xs">
           <?= shamsi_date('d F, Y', get_the_time('U')); ?>
         </span>
    </div>
</a>