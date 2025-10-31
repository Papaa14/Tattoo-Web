<script setup lang="ts">
import GuestLayout from '@/layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const selectedImage = ref('');
const showModal = ref(false);

const openImage = (imageSrc: string) => {
    selectedImage.value = imageSrc;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selectedImage.value = '';
};
</script>

<template>
    <Head title="RetroInk" />

    <GuestLayout>
        <!-- Hero Section -->
        <section class="relative h-[70vh] flex flex-col items-center justify-center text-center overflow-hidden">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 bg-[url('/Images/banner.jpg')] bg-cover bg-center"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-gray-900/80 to-black/90"></div>

            <!-- Content -->
            <div class="relative z-10">
                <h1 class="text-6xl font-bold mb-4">Ink Your Story</h1>
                <p class="text-xl text-gray-300 mb-8">Explore Timeless Tattoo Designs & Compete with the Best</p>
                <div class="space-x-4">
                    <Link href="/register" class="bg-red-600 hover:bg-red-700 px-8 py-3 rounded-md font-semibold text-lg transition-colors">
                        Get One
                    </Link>
                    <Link href="/about" class="border border-gray-600 hover:border-gray-400 px-8 py-3 rounded-md font-semibold text-lg transition-colors">
                        About Us
                    </Link>
                </div>
            </div>
        </section>


       <!-- About Section -->
<section id="about" class="bg-slate-900 py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Image Side -->
            <div class="relative">
                <div class="absolute inset-0 bg-red-600/20 rounded-lg transform rotate-3"></div>
                <div class="relative bg-gray-800 p-8 rounded-lg shadow-2xl">
                    <img src="/Images/5.jpeg" alt="Tattoo Art" class="w-full h-96 object-cover rounded-lg">
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-red-600/30 rounded-full blur-xl"></div>
                    <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-gray-900/50 rounded-full blur-2xl"></div>
                </div>
            </div>

            <!-- Text Side -->
            <div>
                <h2 class="text-4xl font-bold mb-6">About RetroInk</h2>
                <p class="text-lg text-gray-300">
                    Where art meets skin.
                    At Retro Ink, every design tells a story — yours. Our world-class artist blend precision, passion, and creativity to craft tattoos that capture your essence. Choose your design or let our pro bring your vision to life. You don't just wear ink here — you wear confidence.
                </p>
            </div>
        </div>
    </div>
</section>



<section class="bg-gray-800 py-20">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-white">Our Recent Art</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="bg-gray-700 p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <img
                    src="/Images/tattoo1.jpg"
                    alt="Traditional Style"
                    class="w-full h-48 object-cover rounded-md mb-4 cursor-pointer hover:opacity-90 transition-opacity"
                    @click="openImage('/Images/tattoo1.jpg')"
                >
                <h3 class="font-semibold mb-2 text-white">Traditional Style</h3>
                <p class="text-sm text-gray-300">Classic tattoo designs with bold lines and vibrant colors</p>
            </div>
            <div class="bg-gray-700 p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <img
                    src="/Images/tattoo2.jpg"
                    alt="Realism"
                    class="w-full h-48 object-cover rounded-md mb-4 cursor-pointer hover:opacity-90 transition-opacity"
                    @click="openImage('/Images/tattoo2.jpg')"
                >
                <h3 class="font-semibold mb-2 text-white">Realism</h3>
                <p class="text-sm text-gray-300">Photorealistic tattoos that capture life-like details</p>
            </div>
            <div class="bg-gray-700 p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <img
                    src="/Images/tattoo3.jpg"
                    alt="Blackwork"
                    class="w-full h-48 object-cover rounded-md mb-4 cursor-pointer hover:opacity-90 transition-opacity"
                    @click="openImage('/Images/tattoo3.jpg')"
                >
                <h3 class="font-semibold mb-2 text-white">Blackwork</h3>
                <p class="text-sm text-gray-300">Bold black ink designs and geometric patterns</p>
            </div>
            <div class="bg-gray-700 p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <img
                    src="/Images/tattoo4.jpg"
                    alt="Watercolor"
                    class="w-full h-48 object-cover rounded-md mb-4 cursor-pointer hover:opacity-90 transition-opacity"
                    @click="openImage('/Images/tattoo4.jpg')"
                >
                <h3 class="font-semibold mb-2 text-white">Watercolor</h3>
                <p class="text-sm text-gray-300">Artistic tattoos with flowing, paint-like effects</p>
            </div>
        </div>
        <div class="text-center mt-12">
            <Link href="/competition" class="bg-red-600 hover:bg-red-700 px-8 py-3 rounded-md font-semibold transition-colors text-white">
                Gallery
            </Link>
        </div>
    </div>
</section>


        <!-- Image Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4" @click="closeModal">
            <div class="relative max-w-4xl max-h-full">
                <img :src="selectedImage" alt="Tattoo Preview" class="max-w-full max-h-full object-contain rounded-lg">
                <button @click="closeModal" class="absolute top-4 right-4 text-white bg-black/50 rounded-full p-2 hover:bg-black/70">
                    ✕
                </button>
            </div>
        </div>


     <!-- Contact Section -->
<section id ="contact" class="bg-slate-900 py-20">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Get In Touch</h2>
        <div class="max-w-2xl mx-auto">
            <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="text" placeholder="Your Name" class="bg-gray-800 border border-gray-600 rounded-md px-4 py-3 focus:outline-none focus:border-red-500">
                    <input type="email" placeholder="Your Email" class="bg-gray-800 border border-gray-600 rounded-md px-4 py-3 focus:outline-none focus:border-red-500">
                </div>
                <input type="text" placeholder="Subject" class="w-full bg-gray-800 border border-gray-600 rounded-md px-4 py-3 focus:outline-none focus:border-red-500">
                <textarea placeholder="Your Message" rows="5" class="w-full bg-gray-800 border border-gray-600 rounded-md px-4 py-3 focus:outline-none focus:border-red-500"></textarea>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 py-3 rounded-md font-semibold transition-colors">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</section>
    </GuestLayout>
</template>
