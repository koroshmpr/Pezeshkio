<button x-data="{ open: false}"

        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        x-transition
        class="w-10 h-10 fixed lg:bottom-4 bg-white bottom-24 hover:bg-secondary justify-center border border-secondary/40 transition-all items-center duration-700 flex text-secondary hover:text-white rounded-2xl z-[5]"
        :class="scrolled ? 'right-4' : '-right-full' "
        aria-label="Back to top">
    <svg width="16" height="16" fill="none" viewBox="0 0 16 16" stroke="currentColor">
        <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708z"/>
    </svg>
</button>