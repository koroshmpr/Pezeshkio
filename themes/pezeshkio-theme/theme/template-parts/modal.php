<!-- Modal Background -->
<div
        x-data="{ activeTab: 'now' }"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bg-secondary/50 inset-0 backdrop-blur-sm z-50 flex justify-center items-center "
        x-cloak
        style="display: none;">
    <!-- Modal Content -->
    <div
            class="p-5 bg-white rounded-lg shadow-lg w-[30rem] mx-2 xl:mx-auto min-h-80 relative"
            @click.away="open = false;"
            @keydown.escape.window="open = false;">
        <!-- Modal Header -->
        <div class="flex justify-between items-center absolute right-2 top-2">
            <div class="inline-flex w-full justify-start items-center">
                <button @click="open = false;">
                    <i class="ri-close-fill text-4xl leading-none"></i>
                </button>
            </div>
        </div>
        <!-- Tabs Navigation -->
        <div class="flex justify-center space-x-4 mb-4 mt-1">
            <button
                    @click="activeTab = 'now'"
                    :class="{'border border-warning bg-warning/20': activeTab === 'now'}"
                    class="py-2 px-6 text-xl font-medium focus:outline-none rounded-lg">
                ثبت سوال
            </button>
<!--            <button-->
<!--                    @click="activeTab = 'other'"-->
<!--                    :class="{'border border-warning bg-warning/20': activeTab === 'other'}"-->
<!--                    class="py-2 px-6 text-xl font-medium focus:outline-none rounded-lg">-->
<!--                ویزیت آنلاین-->
<!--            </button>-->
        </div>
        <!-- Modal Body -->
        <div>
            <!-- Tab Content for "What's Showing Now" -->
            <div x-show="activeTab === 'now'">
                <?php get_template_part('template-parts/forum/question-form'); ?>
            </div>
            <!-- Tab Content for "Another Content" -->
<!--            <div x-show="activeTab === 'other'">-->
<!--                <a href="/visit"-->
<!--                   class="bg-secondary flex py-2 px-2 mt-20 rounded-lg font-bold text-white lg:text-xl gap-2 w-full text-center justify-center">-->
<!--                    رزرو نوبت-->
<!--                    <i class="ri-calendar-2-line"></i>-->
<!--                </a>-->
<!--            </div>-->
        </div>
    </div>
</div>
