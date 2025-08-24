<template>
    <div class="main-container mt-3 grid grid-cols-4 gap-3 lg:gap-8"
        style="background-image: url('/assets/images/category_bg.png');">
        <div class="col-span-4 lg:col-span-1 lg:flex md:flex flex-col shadow rounded-lg hidden">
            <MenuCategory v-for="category in master.categories.slice(0, 7)" :key="category.id" :category="category"
                @update:click="hiddenPopover" />
        </div>
        <div class="col-span-4 lg:col-span-3 h-[180px] sm:h-[200px] md:h-[300px] lg:h-[400px] xl:h-[525px]">
            <!-- Main Banner Slider -->
            <swiper :navigation="true" :pagination="{ clickable: true }" :slides-per-view="1" :space-between="20"
                :modules="modules" class="mySwiper" :loop="false"
                :autoplay="{ delay: 3000, disableOnInteraction: true }">
                <swiper-slide v-for="banner in banners" :key="banner.id">
                    <div class="w-full h-full">
                        <img :src="banner.thumbnail" loading="lazy" class="w-full rounded-lg object-cover h-full" />
                    </div>
                </swiper-slide>
            </swiper>
        </div>
    </div>
</template>

<script setup>
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination, A11y } from 'swiper/modules';
import MenuCategory from './MenuCategory.vue';
import 'swiper/css';

import 'swiper/css/navigation';
import 'swiper/css/pagination';
import { useMaster } from '../stores/MasterStore'
const master = useMaster();

const modules = [
    Navigation, Pagination, A11y
];

const props = defineProps({
    banners: Array
})

const hiddenPopover = () => {
    open = false
}
</script>

<style>
.mySwiper {
    width: 100%;
    height: 100%;
}

.mySwiper .swiper-button-prev,
.mySwiper .swiper-button-next {
    position: absolute;
    width: 28px;
    height: 28px;
    background-color: #fff;
    color: #475569 !important;
    border-radius: 8px !important;
    margin-top: auto;
}

.mySwiper .swiper-button-next {
    left: auto;
    right: 20px;
    bottom: 20px;
}

.mySwiper .swiper-button-prev {
    left: auto;
    right: 58px;
    bottom: 20px;
}

.mySwiper .swiper-button-prev:after,
.mySwiper .swiper-button-next:after {
    font-size: 16px !important;
}

.mySwiper .swiper-pagination-bullet-active {
    @apply bg-primary w-6 h-2 rounded;
}
</style>
