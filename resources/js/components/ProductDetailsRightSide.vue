<template>
    <div class="flex flex-col md:flex-row xl:flex-col items-center gap-6">

        <!-- Shipping Charge and Estimated delivery time -->
        <div
            class="w-full grow md:flex lg:gap-6 xl:block p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-2 xl:space-y-4">

            <!-- Delivery charge -->
            <div class="flex grow flex-col items-start xl:flex-row xl:items-center gap-2 xl:gap-3">
                <div class="w-10 h-10 bg-slate-100 rounded-xl justify-center items-center flex">
                    <img :src="'/assets/icons/money.svg'" alt="" class="w-6 h-6">
                </div>
                <div>
                    <div class="text-slate-500 text-base font-normal leading-normal">
                        {{ $t('Delivery charge') }}
                    </div>
                    <div class="mt-1 text-slate-950 text-base font-bold leading-normal">
                        {{ masterStore.showCurrency(masterStore.delivery_charge ?? 0) }}
                    </div>
                </div>
            </div>

            <!-- Estimated delivery time -->
            <div class="flex grow flex-col items-start xl:flex-row xl:items-center gap-2 xl:gap-3">
                <div class="w-10 h-10 bg-slate-100 rounded-xl justify-center items-center flex">
                    <img :src="'/assets/icons/clock.svg'" alt="" class="w-6 h-6">
                </div>
                <div>
                    <div class="text-slate-500 text-base font-normal leading-normal">
                        {{ $t('Estimated delivery time') }}
                    </div>
                    <div class="mt-1 text-slate-950 text-base font-bold leading-normal">
                        {{ masterStore.estimated_delivery_time ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Popular Products -->
    <div class="mt-8">
        <div class="text-slate-800 text-base font-medium leading-normal">
            {{ $t('Popular Products From Them') }} 
        </div>

        <div class="flex gap-4 md:grid md:grid-cols-2 lg:grid-cols-3 xl:block xl:space-y-4 mt-4 overflow-x-auto">
            <div v-for="product in popularProducts" :key="product.id" class="w-[320px]  md:w-full shrink-0">
                <ProductCardHorizontal :product="product" />
            </div>
        </div>

    </div>
</template>

<script setup>
import { StarIcon } from '@heroicons/vue/24/solid';
import ProductCardHorizontal from './ProductCardHorizontal.vue';

import { useMaster } from "../stores/MasterStore";
const masterStore = useMaster();

const props = defineProps({
    product: Object,
    popularProducts: Array
});

</script>

<style lang="scss" scoped></style>
