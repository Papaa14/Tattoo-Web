<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage, router } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { Users, Calendar, Image, Mail } from 'lucide-vue-next';

const props = defineProps<{
    stats?: {
        users: number;
        bookings: number;
        images: number;
        messages: number;
    };
    recentBookings?: Array<{
        id: number;
        client_name: string;
        description: string;
        preferred_date: string;
        phone: string;
    }>;
    recentMessages?: Array<{
        id: number;
        name: string;
        email: string;
        subject: string;
        message: string;
        created_at: string;
    }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];
const { props: pageProps } = usePage();

onMounted(() => {
    if (pageProps.auth.user?.role === 'user') {
        router.visit('/home');
    }
});
</script>


<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
             <div class="bg-slate-800 p-4 rounded mb-4">
                <p>Debug - Stats: {{ JSON.stringify(props.stats) }}</p>
                <p>Debug - Recent Bookings: {{ JSON.stringify(props.recentBookings) }}</p>
                <p>Debug - Recent Messages: {{ JSON.stringify(props.recentMessages) }}</p>
            </div>
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <!-- Users Card -->
                <div class="bg-slate-800 rounded-xl border border-sidebar-border/70 p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-100">Total Users</h3>
                        <p class="text-2xl font-bold text-gray-900">{{ props.stats?.users || 0 }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <Users class="w-6 h-6 text-blue-600" />
                    </div>
                </div>

                <!-- Bookings Card -->
                <div class="bg-slate-800 rounded-xl border border-sidebar-border/70 p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-100">Total Bookings</h3>
                        <p class="text-2xl font-bold text-gray-900">{{ props.stats?.bookings || 0 }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <Calendar class="w-6 h-6 text-green-600" />
                    </div>
                </div>

                <!-- Images Card -->
                <div class="bg-slate-800 rounded-xl border border-sidebar-border/70 p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-100">Gallery Images</h3>
                        <p class="text-2xl font-bold text-gray-900">{{ props.stats?.images || 0 }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <Image class="w-6 h-6 text-purple-600" />
                    </div>
                </div>
            </div>

            <!-- Messages Card -->
            <div class="bg-slate-800 rounded-xl border border-sidebar-border/70 p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Unread Messages</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ props.stats?.messages || 0 }}</p>
                    <p class="text-sm text-gray-600 mt-1">Contact form submissions</p>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                    <Mail class="w-6 h-6 text-red-600" />
                </div>
            </div>
              <!-- Recent Activity Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Bookings -->
                <div class="bg-slate-800 rounded-xl border border-sidebar-border/70 p-6">
                    <h3 class="text-lg font-semibold text-gray-100 mb-4">Recent Bookings</h3>
                    <div class="space-y-3">
                        <div v-for="booking in props.recentBookings" :key="booking.id"
                             class="bg-slate-700 rounded-lg p-4 border border-gray-600">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-medium text-gray-100">{{ booking?.client_name }}</h4>
                                <span class="text-xs text-gray-400">{{ booking.preferred_date }}</span>
                            </div>
                            <p class="text-sm text-gray-300 mb-2">{{ booking.description }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-400">{{ booking.phone }}</span>
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                    Pending
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Messages -->
                <div class="bg-slate-800 rounded-xl border border-sidebar-border/70 p-6">
                    <h3 class="text-lg font-semibold text-gray-100 mb-4">Recent Messages</h3>
                    <div class="space-y-3">
                        <div v-for="message in props.recentMessages" :key="message.id"
                             class="bg-slate-700 rounded-lg p-4 border border-gray-600">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-medium text-gray-100">{{ message.name }}</h4>
                                <span class="text-xs text-gray-400">{{ message.created_at }}</span>
                            </div>
                            <p class="text-sm text-gray-300 mb-2">{{ message.subject }}</p>
                            <p class="text-xs text-gray-400 mb-2">{{ message.message }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-400">{{ message.email }}</span>
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                    Unread
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </AppLayout>
</template>
