<template>
    <div class="space-y-4">

        <!-- Cart Wise Basket products -->
        <div v-for="cart in basketStore.products" :key="cart.id" class="border border-slate-100 rounded-xl">
            <!-- product item -->
            <div class="p-4 flex flex-col gap-3">
                <div v-for="product in cart.products" :key="product.id">
                    <BasketProductItem :product="product" />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import BasketProductItem from './BasketProductItem.vue';
import { useBaskerStore } from '../stores/BasketStore';

const basketStore = useBaskerStore();
</script>
