<script setup lang="ts">
import GuestLayout from '@/layouts/GuestLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Upload } from 'lucide-vue-next';

const uploadedFile = ref<File | null>(null);
const description = ref('');
const selectedGalleryImage = ref('');

const galleryImages = [
    '/Images/tattoo1.jpg',
    '/Images/tattoo2.jpg',
    '/Images/tattoo3.jpg',
    '/Images/tattoo4.jpg'
];

const handleFileUpload = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        uploadedFile.value = target.files[0];
        selectedGalleryImage.value = '';
    }
};

const selectGalleryImage = (imagePath: string) => {
    selectedGalleryImage.value = imagePath;
    uploadedFile.value = null;
};
</script>


<template>
    <Head title="Book Your Tattoo - Retro Ink" />

    <GuestLayout>
        <section class="container mx-auto px-4 py-20">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold mb-6">Book Your Tattoo</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Ready to turn your vision into reality? Choose a design from our gallery or upload your own idea.
                </p>
            </div>

            <div class="max-w-4xl mx-auto">
                <form class="bg-gray-800 rounded-lg p-8 space-y-8">
                    <!-- Image Selection Section -->
                    <div>
                        <h2 class="text-2xl font-bold mb-6">Choose Your Design</h2>

                        <!-- Gallery Selection -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold mb-4">Select from Gallery</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div
                                    v-for="image in galleryImages"
                                    :key="image"
                                    @click="selectGalleryImage(image)"
                                    :class="[
                                        'cursor-pointer rounded-lg overflow-hidden border-2 transition-all',
                                        selectedGalleryImage === image ? 'border-red-500 ring-2 ring-red-500/50' : 'border-gray-600 hover:border-gray-400'
                                    ]"
                                >
                                    <img :src="image" :alt="'Gallery Image'" class="w-full h-32 object-cover">
                                </div>
                            </div>
                        </div>

                        <!-- Upload Section -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold mb-4">Or Upload Your Own</h3>
                            <div class="border-2 border-dashed border-gray-600 rounded-lg p-8 text-center hover:border-gray-400 transition-colors">
                                <input
                                    type="file"
                                    @change="handleFileUpload"
                                    accept="image/*"
                                    class="hidden"
                                    id="file-upload"
                                >
                                <label for="file-upload" class="cursor-pointer">
                                    <Upload class="mx-auto mb-4 text-gray-400" :size="48" />
                                    <p class="text-gray-300 mb-2">Click to upload your design</p>
                                    <p class="text-sm text-gray-500">PNG, JPG up to 10MB</p>
                                </label>
                                <div v-if="uploadedFile" class="mt-4 text-green-400">
                                    ✓ {{ uploadedFile.name }} selected
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div>
                        <h2 class="text-2xl font-bold mb-4">Tell Us About Your Vision</h2>
                        <textarea
                            v-model="description"
                            placeholder="Describe your tattoo idea, preferred size, placement, colors, style, or any special requests..."
                            rows="6"
                            class="w-full bg-gray-700 border border-gray-600 rounded-md px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500"
                        ></textarea>
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Preferred Date</label>
                            <input
                                type="date"
                                class="w-full bg-gray-700 border border-gray-600 rounded-md px-4 py-3 text-white focus:outline-none focus:border-red-500"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Phone Number</label>
                            <input
                                type="tel"
                                placeholder="Your phone number"
                                class="w-full bg-gray-700 border border-gray-600 rounded-md px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-red-500"
                            >
                        </div>
                    </div>

                    <!-- Book Now Button -->
                    <div class="text-center pt-6">
                        <button
                            type="submit"
                            class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 px-12 py-4 rounded-lg font-bold text-lg transition-all transform hover:scale-105 shadow-lg hover:shadow-xl"
                        >
                            Book Now
                        </button>
                        <p class="text-sm text-gray-400 mt-4">
                            We'll contact you within 24 hours to confirm your appointment
                        </p>
                    </div>
                </form>
            </div>
        </section>
    </GuestLayout>
</template>
