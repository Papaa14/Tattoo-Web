<script setup lang="ts">
import GuestLayout from '@/layouts/GuestLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="News - Retro Ink" />

    <GuestLayout>
        <section class="container mx-auto px-4 py-20 pb-70">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold mb-6">Latest News</h1>
                <p class="text-lg text-gray-300 max-w-3xl mx-auto">
                    Stay updated with the latest happenings at Retro Ink and the tattoo world.
                </p>
            </div>

            <div class="space-y-8">
                <!-- News Article with Image -->
                <article class="bg-gray-800 rounded-lg overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        <div class="lg:order-1">
                            <img src="/Images/1.jpg" alt="News Image" class="w-full h-64 lg:h-full object-cover">
                        </div>
                        <div class="p-6 lg:order-2">
                            <h2 class="text-2xl font-bold mb-4">New Artist Joins Retro Ink Team</h2>
                            <p class="text-gray-300 mb-4">
                                We're excited to welcome Sarah Martinez, a renowned tattoo artist specializing in watercolor and neo-traditional styles. With over 10 years of experience, Sarah brings fresh creativity to our studio.
                            </p>
                            <span class="text-sm text-gray-500">January 15, 2025</span>
                        </div>
                    </div>
                </article>

                <!-- News Article without Image -->
                <article class="bg-gray-800 rounded-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Studio Hours Extended for Holiday Season</h2>
                    <p class="text-gray-300 mb-4">
                        Starting December 1st, we're extending our studio hours to accommodate the holiday rush. We'll be open Monday through Saturday from 10 AM to 10 PM, and Sundays from 12 PM to 8 PM.
                    </p>
                    <span class="text-sm text-gray-500">December 1, 2024</span>
                </article>

                <!-- News Article with Image (Image on Right) -->
                <article class="bg-gray-800 rounded-lg overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        <div class="p-6 lg:order-1">
                            <h2 class="text-2xl font-bold mb-4">Award-Winning Design at International Convention</h2>
                            <p class="text-gray-300 mb-4">
                                Our artist Mike Johnson took home first place in the Traditional Category at the International Tattoo Convention. The winning piece showcased classic American traditional style with modern techniques.
                            </p>
                            <span class="text-sm text-gray-500">November 20, 2024</span>
                        </div>
                        <div class="lg:order-2">
                            <img src="/Images/2.jpg" alt="Award Winning Tattoo" class="w-full h-64 lg:h-full object-cover">
                        </div>
                    </div>
                </article>
            </div>
        </section>
    </GuestLayout>
</template>
