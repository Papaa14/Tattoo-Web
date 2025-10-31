<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Plus, Edit, Trash2, Eye } from 'lucide-vue-next';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Gallery', href: '/admin/gallery' },
];

const images = ref([
    { id: 1, title: 'Dragon Tattoo', image: '/Images/tattoo1.jpg', category: 'Traditional', status: 'published' },
    { id: 2, title: 'Rose Design', image: '/Images/tattoo2.jpg', category: 'Realistic', status: 'published' },
    { id: 3, title: 'Geometric Art', image: '/Images/tattoo3.jpg', category: 'Modern', status: 'draft' },
]);
</script>

<template>
    <Head title="Gallery" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Gallery Management</h1>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <Plus :size="16" />
                    Add Image
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="image in images" :key="image.id" class="bg-white rounded-lg shadow overflow-hidden">
                    <img :src="image.image" :alt="image.title" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="font-semibold mb-2">{{ image.title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ image.category }}</p>
                        <div class="flex justify-between items-center">
                            <span :class="image.status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
                                  class="px-2 py-1 text-xs rounded-full">
                                {{ image.status }}
                            </span>
                            <div class="flex gap-2">
                                <button class="text-blue-600 hover:text-blue-800 p-1">
                                    <Eye :size="16" />
                                </button>
                                <button class="text-green-600 hover:text-green-800 p-1">
                                    <Edit :size="16" />
                                </button>
                                <button class="text-red-600 hover:text-red-800 p-1">
                                    <Trash2 :size="16" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
