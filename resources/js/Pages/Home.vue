<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    products: Object,
    categories: Array,
    selectedCategory: [String, Number, null],
});

function filterByCategory(categoryId) {
    router.get('/', categoryId ? { category_id: categoryId } : {}, {
        preserveState: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Товары</h1>

            <div class="flex flex-wrap gap-2 mb-6">
                <button
                    @click="filterByCategory(null)"
                    :class="[
                        'px-4 py-2 rounded-lg text-sm font-medium transition',
                        !selectedCategory
                            ? 'bg-indigo-600 text-white'
                            : 'bg-white text-gray-700 hover:bg-gray-50'
                    ]"
                >
                    Все
                </button>
                <button
                    v-for="category in categories"
                    :key="category.id"
                    @click="filterByCategory(category.id)"
                    :class="[
                        'px-4 py-2 rounded-lg text-sm font-medium transition',
                        selectedCategory == category.id
                            ? 'bg-indigo-600 text-white'
                            : 'bg-white text-gray-700 hover:bg-gray-50'
                    ]"
                >
                    {{ category.name }}
                </button>
            </div>
        </div>

        <div v-if="products.data.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <Link
                v-for="product in products.data"
                :key="product.id"
                :href="`/product/${product.id}`"
                class="bg-white rounded-lg shadow hover:shadow-md transition p-6 block"
            >
                <h2 class="text-lg font-semibold text-gray-800 mb-2">{{ product.name }}</h2>
                <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ product.description }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-indigo-600 font-bold text-lg">{{ product.price }} ₽</span>
                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">
                        {{ product.category?.name }}
                    </span>
                </div>
            </Link>
        </div>
        <p v-else class="text-gray-500 text-center py-10">Товары не найдены</p>

        <!-- Pagination -->
        <div v-if="products.links && products.links.length > 3" class="mt-8 flex justify-center gap-1">
            <template v-for="link in products.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    v-html="link.label"
                    :class="[
                        'px-3 py-2 rounded text-sm',
                        link.active
                            ? 'bg-indigo-600 text-white'
                            : 'bg-white text-gray-700 hover:bg-gray-50'
                    ]"
                    preserve-state
                />
                <span
                    v-else
                    v-html="link.label"
                    class="px-3 py-2 rounded text-sm text-gray-400"
                />
            </template>
        </div>
    </AppLayout>
</template>
