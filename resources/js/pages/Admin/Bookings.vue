<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Plus, Edit, Trash2, Eye } from 'lucide-vue-next';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Bookings', href: '/admin/bookings' },
];

const bookings = ref([
    { id: 1, client: 'John Doe', design: 'Dragon Tattoo', date: '2024-01-15', status: 'confirmed' },
    { id: 2, client: 'Jane Smith', design: 'Rose Design', date: '2024-01-18', status: 'pending' },
    { id: 3, client: 'Mike Johnson', design: 'Custom Design', date: '2024-01-20', status: 'completed' },
]);
</script>

<template>
    <Head title="Bookings" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Bookings Management</h1>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <Plus :size="16" />
                    Add Booking
                </button>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Design</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="booking in bookings" :key="booking.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ booking.client }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ booking.design }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ booking.date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="{
                                    'bg-green-100 text-green-800': booking.status === 'confirmed',
                                    'bg-yellow-100 text-yellow-800': booking.status === 'pending',
                                    'bg-blue-100 text-blue-800': booking.status === 'completed'
                                }" class="px-2 py-1 text-xs rounded-full">
                                    {{ booking.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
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
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
