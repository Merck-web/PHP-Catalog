<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    product: Object,
});
</script>

<template>
    <AppLayout>
        <div class="mb-4">
            <Link href="/" class="text-indigo-600 hover:text-indigo-800">&larr; Назад к каталогу</Link>
        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <div class="flex justify-between items-start mb-4">
                <h1 class="text-3xl font-bold text-gray-800">{{ product.name }}</h1>
                <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded">
                    {{ product.category?.name }}
                </span>
            </div>

            <p class="text-2xl font-bold text-indigo-600 mb-6">{{ product.price }} ₽</p>

            <div v-if="product.description" class="prose text-gray-600">
                <p>{{ product.description }}</p>
            </div>
        </div>
    </AppLayout>
</template>
