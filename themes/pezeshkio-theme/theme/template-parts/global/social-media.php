<div class="flex flex-col gap-y-3 justify-center lg:justify-start items-center lg:items-start">
    <span>ما را در شبکه‌های اجتماعی دنبال کنید</span>
    <div class="w-full flex gap-3 items-center justify-center lg:justify-start">
        <?php
        $socials = get_field('social', 'option');
        if ($socials):
            foreach ($socials as $social):?>
                <a aria-label="<?= $social['name']; ?>" class="hover:text-warning" target="_blank"
                   href="<?= $social['link']['url'] ?? ''; ?>">
                    <?php
                    $args = array(
                        'size' => 25
                    );
                    get_template_part('template-parts/svg/socials/' . $social['name'], null, $args); ?>
                </a>
            <?php endforeach;
        endif;
        ?>
    </div>
</div>