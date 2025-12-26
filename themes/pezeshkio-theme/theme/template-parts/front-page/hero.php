<?php
$hero = get_field('hero');
$image = $hero['image'];
$button = $hero['button'];
$video = $hero['video'];
?>
<section class="py-10 mt-6 grid bg-white overflow-hidden relative <?= $video['desktop'] ? 'min-h-[60vh]' : '' ?>">
    <?php if ($video['desktop']): ?>
      <div class="absolute inset-0 z-[0] bg-black">
          <video x-data="{ duration: 0, currentTime: 0 }"
                 x-init="$el.addEventListener('loadedmetadata', () => duration = $el.duration);
                    $el.addEventListener('timeupdate', () => currentTime = $el.currentTime);"
                 :class="(currentTime <= 5 || (duration - currentTime) <= 5) ? 'opacity-30' : 'opacity-50'"
                 class="transition-all duration-[1500ms] ease-linear size-full object-cover"
                 autoplay muted loop>
              <source media="(max-width: 575px)"  src="<?= $video['mobile']['url']; ?>" type="video/mp4">
              <source media="(min-width: 576px)"  src="<?= $video['desktop']['url']; ?>" type="video/mp4">
          </video>
      </div>
    <?php endif; ?>
    <div class="container <?= $video['desktop'] ? 'text-white' : 'text-black' ?> flex flex-col z-[1] justify-center h-full">
        <h1 class="text-center font-bold text-3xl opacity-100 lg:text-4xl"><?= $hero['title'] ?? ''; ?></h1>
        <div class="flex flex-wrap gap-y-6 items-center <?= $image ? 'lg:justify-between' : ''; ?> justify-center lg:mt-12 mt-4">
            <div data-aos='zoom-in'
                 class="flex flex-col gap-y-3 <?= $image ? 'lg:basis-1/2' : 'lg:basis-11/12 items-center' ?>  lg:px-12">
                <article class="text-md <?= $image ? 'lg:text-xl' : 'lg:text-2xl' ?> max-lg:text-center">
                    <?= $hero['content'] ?? ''; ?>
                </article>
                <?php if ($button): ?>
                    <a class="<?= $video['desktop'] ? 'bg-white text-secondary' : 'bg-secondary text-white' ?> mt-5 lg:w-fit w-full text-center px-12 py-3 text-xl hover:brightness-150 transition-colors rounded-xl"
                       href="<?= $hero['button_link']['url'] ?? ''; ?>"><?= $button; ?></a>
                <?php endif; ?>
            </div>
            <?php if ($image): ?>
                <div data-aos="zoom-out" data-aos-delay="200" class="lg:basis-1/2 max-lg:order-first">
                    <img class="w-full h-auto object-cover rounded-3xl" src="<?= $image['url'] ?? '' ?>"
                         alt="<?= $image['title'] ?? '' ?>">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>