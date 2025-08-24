<template>
    <div class="group relative">
        <div class="p-2 border-b border-[#f6f7f9] bg-white rounded-lg justify-between items-center inline-flex w-full cursor-pointer hover:bg-[#d0f7ef]/60 hover:text-primary"
            :class="(props.category?.id == route.params?.slug) ? 'border-primary' : 'border-slate-100'"
            @click="onClick">
            <div class="justify-start items-center gap-1.5 flex">
                <img class="w-[58px] h-[58px] rounded-lg" :src="props.category?.thumbnail" />
                <div class="text-center text-slate-600 text-base font-medium leading-normal">
                    {{ props.category?.name }}
                </div>
            </div>
            <div class="w-6 h-6" v-if="props.category?.sub_categories?.length > 0">
                <ChevronRightIcon class="w-4 h-4 text-slate-600" />
            </div>
        </div>

        <transition enter-active-class="transition ease-out duration-500" enter-from-class="opacity-0 translate-y-1"
            enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-300"
            leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 translate-y-1">
            <div v-if="props.category?.sub_categories?.length > 0"
                class="absolute top-0 -right-full w-full bg-white rounded-lg shadow z-50 group-hover:flex pt-2 hidden flex-col gap-1">
                <div v-for="subcategory in props.category?.sub_categories" :key="subcategory.id"
                    class="p-2 border-b border-[#f6f7f9] bg-white rounded-lg justify-between items-center inline-flex cursor-pointer hover:bg-slate-100 hover:text-primary"
                    @click="subcategoryProduct(subcategory)">
                    <div class="justify-start items-center gap-1.5 flex">
                        <img class="w-[45px] h-[45px] rounded-lg" :src="subcategory?.thumbnail" />
                        <div class="text-center text-slate-600 text-base font-medium leading-normal">
                            {{ subcategory?.name }}
                        </div>
                    </div>
                    <div class="w-6 h-6 ml-5 mt-2">
                        <ChevronRightIcon class="w-4 h-4 text-slate-600" />
                    </div>
                </div>
            </div>
        </transition>
    </div>
</template>

<script setup>
import { useRouter, useRoute } from 'vue-router';
import { ChevronRightIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    category: Object
});

const emit = defineEmits(['update:click']);

const router = useRouter();
const route = useRoute();

const onClick = () => {
    emit('update:click', true);
    router.push('/categories/' + props.category?.id);
}

const subcategoryProduct = (subcategory) => {
    emit('update:click', true);
    router.push('/categories/' + props.category?.id + '?subcategory=' + subcategory?.id);
}

</script>