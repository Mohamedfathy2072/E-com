<template>
    <router-link :to="`/categories/${props.category?.id}`" class="w-full">
        <div
            class="p-4 bg-white rounded-2xl border border-slate-100 hover:border-primary transition duration-300 group">
            <div class="w-full overflow-hidden 2xl:h-32 xl:h-24 lg:h-24 md:h-36 sm:h-36 h-28">
                <img :src="props.category?.thumbnail"
                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110" loading="lazy" />
            </div>
            <div
                class="text-center text-slate-600 group-hover:text-primary transition-all text-base font-medium leading-normal truncate mt-2">
                {{ props.category?.name }}
            </div>
        </div>
    </router-link>
</template>

<script setup>

const props = defineProps({
    category: Object
});

</script>
