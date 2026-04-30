<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = page.props.auth?.user;
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <Link href="/" class="text-xl font-bold text-gray-800">
                        Каталог товаров
                    </Link>
                    <div class="flex items-center gap-4">
                        <template v-if="user">
                            <Link href="/admin/products" class="text-gray-600 hover:text-gray-900">
                                Админ-панель
                            </Link>
                            <Link href="/logout" method="post" as="button" class="text-gray-600 hover:text-gray-900">
                                Выйти
                            </Link>
                        </template>
                        <template v-else>
                            <Link href="/login" class="text-gray-600 hover:text-gray-900">
                                Войти
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>
