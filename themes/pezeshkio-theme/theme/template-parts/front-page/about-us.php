<?php
$about = get_field('about_us');
?>
<section class="bg-secondary text-white py-8 lg:py-12">
    <div class="container flex flex-col justify-center items-center gap-y-6">
        <h2 class="text-center font-bold text-3xl lg:text-4xl"><?= $about['title'] ?? ''; ?></h2>
        <article class="text-md lg:text-lg text-justify text-white/70">
            <?= $about['content'] ?? ''; ?>
        </article>
        <?php if ($about['button_link']['url']): ?>
            <a class="bg-white w-fit text-secondary px-12 py-1 lg:py-3 text-xl hover:bg-secondary hover:brightness-150 hover:text-white transition-colors rounded-xl"
               href="<?= $about['button_link']['url']; ?>"><?= $about['button'] ?? ''; ?></a>
        <?php endif; ?>
    </div>
</section>