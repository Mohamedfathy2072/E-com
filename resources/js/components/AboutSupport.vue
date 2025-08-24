<template>
    <div class="main-container mt-12">
        <div class="bg-white rounded-xl grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-8">
            <div class="bg-no-repeat bg-center bg-cover rounded-lg" style="background-image: url('/assets/images/fastest_delivery.png');">
                <div class="h-40 p-4 flex flex-col justify-center items-center bg-black/50 backdrop-blur-sm rounded-lg">
                    <div class="bg-[#8aeb98]/30 p-4 rounded-full w-24 h-24 mt-3">
                        <img :src="'/assets/icons/delivery.svg'" alt="delivery" class="bg-[#1ca030] p-3 rounded-full w-full h-full object-cover">
                    </div>
                    <div class="text-white text-xl font-semibold leading-loose">
                        {{ $t('Fast delivery ') }}
                    </div>
                </div>
            </div>

            <div class="bg-no-repeat bg-center bg-cover rounded-lg" style="background-image: url('/assets/images/customer_support.png');">
                <div class="h-40 p-4 flex flex-col justify-center items-center bg-black/50 backdrop-blur-sm rounded-lg">
                    <div class="bg-[#067bff]/30 p-4 rounded-full w-24 h-24 mt-3">
                        <img :src="'/assets/icons/customer_service.svg'" alt="delivery" class="bg-[#067bff] p-3 rounded-full w-full h-full object-cover">
                    </div>
                    <div class="text-white text-xl font-semibold leading-loose">
                        {{ $t('12/6 Customer Service') }}
                    </div>
                </div>
            </div>

            <div class="bg-no-repeat bg-center bg-cover rounded-lg" style="background-image: url('/assets/images/money_back.png');">
                <div class="h-40 p-4 flex flex-col justify-center items-center bg-black/50 backdrop-blur-sm rounded-lg">
                    <div class="bg-[#8aeb98]/30 p-4 rounded-full w-24 h-24 mt-3">
                        <img :src="'/assets/icons/shield-tick.svg'" alt="delivery" class="bg-[#1ca030] p-3 rounded-full w-full h-full object-cover">
                    </div>
                    <div class="text-white text-xl font-semibold leading-loose">
                        {{ $t('Money Back Guarantee') }}
                    </div>
                </div>
            </div>

            <div class="bg-no-repeat bg-center bg-cover rounded-lg" style="background-image: url('/assets/images/easy_returns.png');">
                <div class="h-40 p-4 flex flex-col justify-center items-center bg-black/50 backdrop-blur-sm rounded-lg">
                    <div class="bg-[#b538f0]/30 p-4 rounded-full w-24 h-24 mt-3">
                        <img :src="'/assets/icons/convert-3d-cube.svg'" alt="delivery" class="bg-[#b538f0] p-3 rounded-full w-full h-full object-cover">
                    </div>
                    <div class="text-white text-xl font-semibold leading-loose">
                        {{ $t('7-days easy returns') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>

</script>

<style lang="scss" scoped></style>
