<template>
    <div class="space-y-4 mt-3 transition duration-300">
        <div class="px-4 py-3 bg-slate-50 rounded-xl border border-slate-100">

            <div class="space-y-2 divide-y divide-slate-200">
                <!-- item 1-->
                <div class="flex gap-4 justify-start w-full items-center pt-1">
                    <div class="w-[72px] h-[95px]">
                        <img :src="basketStore.buyNowProduct?.product.thumbnail ? basketStore.buyNowProduct?.product.thumbnail : basketStore.buyNowProduct?.product.thumbnails[0]?.thumbnail"
                            class="w-full h-full object-contain" />
                    </div>
                    <div class="flex flex-col gap-1 w-full">
                        <!-- Brand -->
                        <div class="text-primary text-xs font-normal leading-none">
                            {{ basketStore.buyNowProduct?.product.brand }}
                        </div>
                        <!-- basketStore.buyNowProduct? Name -->
                        <div class="text-slate-950 text-base font-normal leading-normal">
                            {{ basketStore.buyNowProduct?.product.name }}
                        </div>
                        <div class="flex flex-wrap justify-between items-center gap-3">
                            <!-- Size and color -->
                            <div class="flex items-center gap-1">
                                <div v-if="basketStore.buyNowProduct?.size"
                                    class="min-w-8 text-center px-2 py-1 bg-slate-100 rounded text-slate-800 text-xs font-normal">
                                    {{ basketStore.buyNowProduct?.size.name }}
                                </div>
                                <div v-if="basketStore.buyNowProduct?.color" class="px-2 py-1 bg-slate-100 rounded text-slate-800 text-xs font-normal">
                                    {{ basketStore.buyNowProduct?.color.name }}
                                </div>
                            </div>
                            <!-- quantity and price -->
                            <div class="text-slate-800 text-base font-normal leading-normal flex gap-4 items-center">
                                <!-- Quantity Increase Or Decrease -->
                                <div class="p-1 rounded-lg border border-slate-200 flex gap-2">
                                    <button class="bg-slate-200 w-6 h-6 rounded" @click="decrementQuantity">
                                        <MinusIcon class="w-6 h-6 text-slate-800" />
                                    </button>

                                    <div class="w-6 text-center text-slate-950 text-base font-medium leading-normal">
                                        {{ basketStore.buyNowProduct.quantity }}
                                    </div>

                                    <button class="bg-slate-200 w-6 h-6 rounded" @click="incrementQuantity">
                                        <PlusIcon class="w-6 h-6 text-slate-800" />
                                    </button>
                                </div>
                                <div>
                                    X {{
                                        master.showCurrency(
                                            basketStore.buyNowProduct?.discount_price > 0
                                                ? basketStore.buyNowProduct?.discount_price
                                                : basketStore.buyNowProduct?.price
                                        )
                                    }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useAuth } from "../stores/AuthStore";
import { useMaster } from "../stores/MasterStore";
import { useBaskerStore } from "../stores/BasketStore";
import { MinusIcon, PlusIcon } from '@heroicons/vue/24/solid';

const AuthStore = useAuth();
const master = useMaster();
const basketStore = useBaskerStore();

const incrementQuantity = () => {
    basketStore.buyNowProduct.quantity++;
}
const decrementQuantity = () => {
    if (basketStore.buyNowProduct.quantity > 1) {
        basketStore.buyNowProduct.quantity--;
    }
}
</script>

<style lang="scss" scoped></style>
