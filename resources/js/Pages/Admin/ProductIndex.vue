<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';

defineProps({
    products: Object,
    categories: Array,
});

function deleteProduct(id) {
    if (confirm('Удалить товар?')) {
        router.delete(`/admin/products/${id}`);
    }
}
</script>

<template>
    <AdminLayout>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Товары</h1>
            <Link
                href="/admin/products/create"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition"
            >
                Добавить товар
            </Link>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Название</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Категория</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Цена</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Действия</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ product.id }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ product.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ product.category?.name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ product.price }} ₽</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <Link
                                :href="`/admin/products/${product.id}/edit`"
                                class="text-indigo-600 hover:text-indigo-900 text-sm"
                            >
                                Редактировать
                            </Link>
                            <button
                                @click="deleteProduct(product.id)"
                                class="text-red-600 hover:text-red-900 text-sm"
                            >
                                Удалить
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="products.links && products.links.length > 3" class="mt-6 flex justify-center gap-1">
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
                />
                <span v-else v-html="link.label" class="px-3 py-2 rounded text-sm text-gray-400" />
            </template>
        </div>
    </AdminLayout>
</template>
