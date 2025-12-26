<?php
/* Template Name: Test */
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no `home.php` file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package academy
 */

get_header();
?>

    <div class="container">
        <h1>AlpineJS Search + Radio filter combo 👨‍💻</h1>
        <div x-data="searchFilterCombo" class="relative">
            <label for="search-input" class="block text-gray-700">Search products:</label>
            <input id="search-input" type="text" x-model.debounce.100ms="search" placeholder="Search..."
                   @input="toggleResults()"
                   class="w-full px-4 py-2 border rounded-md shadow-sm focus:ring focus:border-blue-300">

            <!-- Fullscreen overlay for search results -->
            <div class="absolute left-0 right-0 bg-white z-50 overflow-hidden transition-all duration-700"
                 x-ref="searchResults" :class="showResults ? 'max-h-screen' : 'max-h-0'" style="top: 100%;">


                <div class="p-4">
                    <p x-cloak role="status" x-show="filteredProducts().length > 0" class="mt-2 text-sm text-gray-600">
                        Showing <span x-text="filteredProducts().length"></span> product(s)
                    </p>
                    <h2 class="mt-4 text-xl font-semibold" x-show="filteredProducts().length > 0 || noResults">Search
                        Results:</h2>
                    <ul class="mt-2">
                        <template x-if="noResults">
                            <li class="text-red-500">⚠️ No products found. Please modify your search.</li>
                        </template>
                        <template x-for="product in filteredProducts()" :key="product.id">
                            <li x-text="product.name" class="py-2 border-b"></li>
                        </template>
                    </ul>

                </div>
            </div>
        </div>

    </div>
<?php
get_footer();

