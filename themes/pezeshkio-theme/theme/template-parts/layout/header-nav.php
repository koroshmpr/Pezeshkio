<?php
$navbar = get_field('navbar' , 'option');
$one = $navbar['1'];
$two = $navbar['2'];
$three = $navbar['3'];
$four = $navbar['4'];
$textClass = 'text-xs lg:text-sm mt-1 text-nowrap w-fit group-hover:text-secondary/90';
$linkClass = 'flex flex-col justify-center items-center text-secondary/60 w-14 group';
$svgClass = 'text-secondary group-hover:brightness-150 group-hover:scale-105 transition-all';
?>
<nav class="max-w-2xl fixed bottom-5 left-0 right-0 mx-auto z-50 bg-white rounded-full lg:w-1/2 xl:w-1/4 w-11/12 shadow-md border border-gray-200 lg:pt-2 pt-1 lg:pb-1 px-3 flex gap-x-1 justify-between items-center">
    <a href="<?= !empty($one['link']['url']) ? esc_url($one['link']['url']) : esc_url(home_url('/blog')); ?>" class="<?= $linkClass; ?>">
        <svg width="25" height="25" fill="currentColor" class="bi bi-file-earmark-text <?= $svgClass; ?>" viewBox="0 0 16 16">
            <path d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5"/>
            <path d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z"/>
        </svg>
        <span class="<?= $textClass; ?>"><?= !empty($one['title']) ? $one['title'] : 'مجله'; ?></span>
    </a>
    <a href="<?= !empty($two['link']['url']) ? esc_url($two['link']['url']) : esc_url(home_url('/forum')); ?>" class="<?= $linkClass; ?>">
        <svg width="25" height="25" fill="currentColor" class="bi bi-chat-text <?= $svgClass; ?>" viewBox="0 0 16 16">
            <path d="M2.678 11.894a1 1 0 0 1 .287.801 11 11 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8 8 0 0 0 8 14c3.996 0 7-2.807 7-6s-3.004-6-7-6-7 2.808-7 6c0 1.468.617 2.83 1.678 3.894m-.493 3.905a22 22 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a10 10 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105"/>
            <path d="M4 5.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8m0 2.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5"/>
        </svg>
        <span class="<?= $textClass; ?>"> <?= !empty($two['title']) ? $two['title'] : 'انجمن'; ?></span>
    </a>
    <?php
    $args = array(
        'size' => '150',
        'class' => 'bg-secondary transition-all hover:brightness-150 shadow-md scale-150 max-lg:scale-125 border border-white rounded-full p-1 flex justify-center cursor-pointer group',
        'height' => '50',
        'logoSize' => 'w-10'
    );
    get_template_part('template-parts/global/logo', null, $args); ?>
    <a href="<?= !empty($three['link']['url']) ? esc_url($three['link']['url']) : esc_url(home_url('/about')); ?>" class="<?= $linkClass; ?>">
        <svg width="25" height="25" fill="currentColor" class="bi bi-handbag <?= $svgClass; ?>" viewBox="0 0 16 16">
            <path d="M8 1a2 2 0 0 1 2 2v2H6V3a2 2 0 0 1 2-2m3 4V3a3 3 0 1 0-6 0v2H3.36a1.5 1.5 0 0 0-1.483 1.277L.85 13.13A2.5 2.5 0 0 0 3.322 16h9.355a2.5 2.5 0 0 0 2.473-2.87l-1.028-6.853A1.5 1.5 0 0 0 12.64 5zm-1 1v1.5a.5.5 0 0 0 1 0V6h1.639a.5.5 0 0 1 .494.426l1.028 6.851A1.5 1.5 0 0 1 12.678 15H3.322a1.5 1.5 0 0 1-1.483-1.723l1.028-6.851A.5.5 0 0 1 3.36 6H5v1.5a.5.5 0 1 0 1 0V6z"/>
        </svg>
        <span class="<?= $textClass; ?>"><?= !empty($three['title']) ? $three['title'] : 'ابزار سلامت'; ?></span>
    </a>
    <a href="<?= !empty($four['link']['url']) ? esc_url($four['link']['url']) : esc_url(home_url('/visit')); ?>" class="<?= $linkClass; ?>">
        <svg width="25" height="25" fill="currentColor" class="bi bi-info-circle <?= $svgClass; ?>" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
            <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
        </svg>
        <span class="<?= $textClass; ?>"><?= !empty($four['title']) ? $four['title'] : 'مشاوره'; ?></span>
    </a>

</nav>
<?php
/*<div class="<?= $linkClass; ?> cursor-pointer" @click="open = true;">*/
/*        <svg width="25" height="25" fill="currentColor" class="bi bi-plus-circle <?= $svgClass; ?>" viewBox="0 0 16 16">*/
//            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
//            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
//        </svg>
/*        <span class="<?= $textClass; ?>"> سوال</span>*/
//    </div>
?>