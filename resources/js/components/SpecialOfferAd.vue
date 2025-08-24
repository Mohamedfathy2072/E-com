<template>
    <div class="main-container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <img v-for="ad in props.ads.slice(0, 2)" :key="ad.id" class="w-full lg:h-[320px] rounded-3xl object-cover" :src="ad.thumbnail" />
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    ads: Array
})
</script>