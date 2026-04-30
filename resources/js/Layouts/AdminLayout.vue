<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-indigo-600 shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-6">
                        <Link href="/" class="text-white font-bold text-xl">
                            Каталог
                        </Link>
                        <Link href="/admin/products" class="text-indigo-100 hover:text-white">
                            Управление товарами
                        </Link>
                    </div>
                    <Link href="/logout" method="post" as="button" class="text-indigo-100 hover:text-white">
                        Выйти
                    </Link>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>
