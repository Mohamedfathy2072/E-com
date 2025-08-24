<template>
    <div class="main-container h-[200px] sm:h-[320px] bg-no-repeat bg-center bg-cover rounded-lg"
        :style="'background-image: url(\'/assets/images/flash_sale.png\');'">
        <div class="flex justify-end items-center h-full px-4 sm:px-16">
            <div class="w-full sm:w-auto">
                <div class="text-center text-white text-xl sm:text-[32px] font-semibold leading-8 sm:leading-10">
                    Ending In
                </div>
                <div class="flex justify-center items-center gap-2 sm:gap-4 mt-2 sm:mt-3 flex-wrap sm:flex-nowrap">
                    <!-- Days -->
                    <div
                        class="h-12 sm:h-14 px-4 sm:px-6 py-2 bg-white rounded-full flex justify-center items-center gap-1 sm:gap-2">
                        <div
                            class="text-center text-primary text-xl sm:text-[32px] font-semibold leading-8 sm:leading-10">
                            {{ days }}
                        </div>
                        <div
                            class="text-center text-slate-500 text-sm sm:text-base font-normal leading-tight sm:leading-normal">
                            Days
                        </div>
                    </div>
                    <!-- Colon -->
                    <div
                        class="text-white text-3xl sm:text-5xl font-medium leading-tight sm:leading-normal tracking-wide">
                        :</div>
                    <!-- Hours -->
                    <div
                        class="h-12 sm:h-14 px-4 sm:px-6 py-2 bg-white rounded-full flex justify-center items-center gap-1 sm:gap-2">
                        <div
                            class="text-center text-primary text-xl sm:text-[32px] font-semibold leading-8 sm:leading-10">
                            {{ hours }}
                        </div>
                        <div
                            class="text-center text-slate-500 text-sm sm:text-base font-normal leading-tight sm:leading-normal">
                            Hours
                        </div>
                    </div>
                    <!-- Minutes -->
                    <div
                        class="h-12 sm:h-14 px-4 sm:px-6 py-2 bg-white rounded-full flex justify-center items-center gap-1 sm:gap-2">
                        <div
                            class="text-center text-primary text-xl sm:text-[32px] font-semibold leading-8 sm:leading-10">
                            {{ minutes }}
                        </div>
                        <div
                            class="text-center text-slate-500 text-sm sm:text-base font-normal leading-tight sm:leading-normal">
                            Minutes
                        </div>
                    </div>
                    <!-- Seconds -->
                    <div
                        class="h-12 sm:h-14 px-4 sm:px-6 py-2 bg-white rounded-full flex justify-center items-center gap-1 sm:gap-2">
                        <div
                            class="text-center text-primary text-xl sm:text-[32px] font-semibold leading-8 sm:leading-10">
                            {{ seconds }}
                        </div>
                        <div
                            class="text-center text-slate-500 text-sm sm:text-base font-normal leading-tight sm:leading-normal">
                            Seconds
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { ArrowRightIcon } from '@heroicons/vue/24/outline';
import ProductCardHorizontal from './ProductCardHorizontal.vue';
const today = new Date();
const endTime = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 7, 0, 0, 0).getTime();
const days = ref("00");
const hours = ref("00");
const minutes = ref("00");
const seconds = ref("00");

const startCountdown = () => {
    const interval = setInterval(() => {
        const now = new Date().getTime();
        const timeRemaining = endTime - now;

        if (timeRemaining > 0) {
            updateCountdown(timeRemaining);
        } else {
            // Countdown finished
            days.value = "00";
            hours.value = "00";
            minutes.value = "00";
            seconds.value = "00";
            clearInterval(interval); // Stop the countdown
        }
    }, 1000);
};

const updateCountdown = (timeRemaining) => {
    const d = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
    const h = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const m = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
    const s = Math.floor((timeRemaining % (1000 * 60)) / 1000);

    days.value = formatTimeUnit(d);
    hours.value = formatTimeUnit(h);
    minutes.value = formatTimeUnit(m);
    seconds.value = formatTimeUnit(s);
};

const formatTimeUnit = (unit) => {
    return unit < 10 ? `0${unit}` : unit.toString();
};

onMounted(() => {
    startCountdown();
});
const products = [
    {
        id: 1,
        name: 'QuantumCore Pro Gaming Motherboard',
        price: 15.00,
        discount_price: 0,
        discount_percentage: 0,
        total_reviews: 4,
        total_sold: 19,
        rating: 4.5,
        quantity: 0,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 2,
        name: ' SwiftGlide Precision Mouse',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 5,
        total_reviews: 12,
        total_sold: 20,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 3,
        name: ' TitanPro Gaming Laptop',
        price: 20.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 4,
        name: 'QuantumCore Pro Gaming Motherboard',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 0,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 5,
        name: 'Rainbow Sequin Dress',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 6,
        name: 'Rainbow Sequin Dress',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 0,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 7,
        name: 'QuantumCore Pro Gaming Motherboard',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 8,
        name: 'Rainbow Sequin Dress',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 5,
        name: 'Rainbow Sequin Dress',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 6,
        name: 'Rainbow Sequin Dress',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 7,
        name: 'Rainbow Sequin Dress',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    },
    {
        id: 8,
        name: 'Rainbow Sequin Dress',
        price: 15.00,
        discount_price: 10,
        discount_percentage: 50,
        total_reviews: 8,
        total_sold: 14,
        rating: 4.5,
        quantity: 321,
        thumbnail: '/defualt/defualt.jpg'
    }
]

</script>
