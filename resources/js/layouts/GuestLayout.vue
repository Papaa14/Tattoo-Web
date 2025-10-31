<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import { ChevronDown, User, LogOut } from 'lucide-vue-next';

defineProps<{
    title?: string;
}>();

const dropdownOpen = ref(false);

const closeDropdown = (event: Event) => {
    const target = event.target as Element;
    if (!target.closest('.dropdown-container')) {
        dropdownOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', closeDropdown);
});

onUnmounted(() => {
    document.removeEventListener('click', closeDropdown);
});
</script>

<template>
    <div class="bg-slate-900 text-white min-h-screen">
        <!-- Header -->
        <header class="container mx-auto px-4 py-6 flex justify-between items-center">
           <div class="text-2xl font-bold flex items-center space-x-2">
    <img src="/Images/tatto.png" alt="Retro Ink Logo" class="w-8 h-8">
    <Link href="/">Retro Ink</Link>
</div>

            <nav class="hidden md:flex space-x-8 items-center">
                <Link href="/" class="hover:text-red-500 transition-colors">Home</Link>
                <Link href="#about" class="hover:text-red-500 transition-colors">About Us</Link>
                <Link href="#contact" class="hover:text-red-500 transition-colors">Contact Us</Link>
                <Link href="/news" class="hover:text-red-500 transition-colors">News</Link>
                <template v-if="$page.props.auth.user">
                    <Link href="/bookings" class="hover:text-red-500 transition-colors">Bookings</Link>
            </template>
            </nav>
            <div class="flex space-x-4 items-center">
                <template v-if="$page.props.auth.user">
                    <!-- User Dropdown -->
                    <div class="relative dropdown-container">
                        <button
                            @click="dropdownOpen = !dropdownOpen"
                            class="flex items-center space-x-2 bg-gray-800 hover:bg-gray-700 px-3 py-2 rounded-md transition-colors"
                        >
                            <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center">
                                <User :size="16" />
                            </div>
                            <ChevronDown :size="16" />
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            v-show="dropdownOpen"
                            class="absolute right-0 mt-2 w-64 bg-gray-800 rounded-md shadow-lg py-2 z-50"
                        >
                            <div class="px-4 py-3 border-b border-gray-700">
                                <p class="font-semibold">{{ $page.props.auth.user.name }}</p>
                                <p class="text-sm text-gray-400">{{ $page.props.auth.user.email }}</p>
                                  <p class="text-sm text-gray-400">{{ $page.props.auth.user.role }}</p>
                            </div>
                            <Link
                                href="/logout"
                                method="post"
                                as="button"
                                class="w-full flex items-center space-x-2 px-4 py-2 text-left hover:bg-gray-700 transition-colors"
                            >
                                <LogOut :size="16" />
                                <span>Logout</span>
                            </Link>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <Link href="/login" class="border border-gray-600 px-4 py-2 rounded-md font-semibold hover:border-gray-400 transition-colors">
                        Login
                    </Link>
                    <Link href="/register" class="bg-red-600 px-4 py-2 rounded-md font-semibold hover:bg-red-700 transition-colors">
                        Create Account
                    </Link>
                </template>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800">
            <div class="container mx-auto px-4 py-10 text-center">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold mb-4">Retro Ink</h3>
                    <p class="text-gray-400 mb-6">Where art meets skin — and every line turns heads</p>
                </div>

                <p class="text-gray-500">&copy; 2025 Retro Ink. All Rights Reserved.</p>
            </div>
        </footer>
    </div>
</template>
