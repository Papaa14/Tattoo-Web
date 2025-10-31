<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { LayoutDashboard, User, Image, Lock, LogOut, NotebookPen,NewspaperIcon,PhoneCallIcon } from 'lucide-vue-next';

defineProps<{
    title?: string;
}>();
</script>

<template>
    <div class="flex h-screen bg-gray-900 text-white">
        <!-- Sidebar -->
        <aside class="w-64 bg-black flex-shrink-0 p-4">
            <div class="mb-10">
                <div class="flex items-center space-x-4">
                    <img class="w-10 h-10 rounded-full bg-gray-600" src="https://via.placeholder.com/40" alt="User Avatar">
                    <div>
                        <p class="font-semibold">{{ $page.props.auth.user.name }}</p>
                        <p class="text-sm text-gray-400">Level 1</p>
                    </div>
                </div>
            </div>

            <nav class="space-y-2">
                <Link href="/dashboard" class="flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <LayoutDashboard :size="20" />
                    <span>Dashboard</span>
                </Link>
                <Link href="/profile/edit" class="flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <User :size="20" />
                    <span>Profile</span>
                </Link>
                <Link href="#" class="flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <Image :size="20" />
                    <span>Gallery</span>
                </Link>
                <Link href="#" class="flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <PhoneCallIcon :size="20" />
                    <span>Contact Us</span>
                </Link>
                 <Link href="#" class="flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <NewspaperIcon :size="20" />
                    <span>News</span>
                </Link>
                <Link href="/bookings" class="flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <NotebookPen :size="20" />
                    <span>Bookings</span>
                </Link>
                <Link href="#" class="flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <Lock :size="20" />
                    <span>Change Password</span>
                </Link>
                <Link href="/logout" method="post" as="button" class="w-full flex items-center space-x-3 px-4 py-2 rounded-md hover:bg-gray-800 transition-colors">
                    <LogOut :size="20" />
                    <span>Log Out</span>
                </Link>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8">
            <slot />
        </main>
    </div>
</template>
