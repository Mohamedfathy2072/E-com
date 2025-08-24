<template>
    <div class="main-container py-2 flex items-center justify-between gap-8 shadow-sm">

        <div class="hidden md:inline-flex justify-center items-center gap-2.5 lg:gap-4 xl:gap-8 py-2">
            <div class="flex">
                <div>
                    <div class="border-r border-slate-100">
                        <button @click="router.push('/categories')"
                            class="h-10 lg:h-12 flex items-center gap-2 outline-none rounded-lg transition-all text-slate-600">
                            <div
                                class="xl:w-[280px] h-10 py-2 border-b-2 border-transparent text-base font-normal text-slate-600 flex items-center gap-2">
                                <img :src="open ? '/assets/icons/menuActive.svg' : '/assets/icons/menu.svg'" alt=""
                                class="w-6 h-6" />
                                {{ $t('Category Menu') }}
                            </div>
                            <div class="w-12 md:w-auto lg:w-12 flex items-center justify-center">
                                <!-- <img :src="'/assets/icons/caret-down.svg'" alt=""
                                class="w-6 h-6" /> -->
                            </div>
                        </button>
                    </div>
                </div>

            </div>
            <router-link to="/" class="h-10 py-2 border-b-2 border-transparent text-base font-normal text-slate-600">
                {{ $t('Home') }}
            </router-link>

            <div class="w-[0px] h-4 border border-slate-200"></div>

            <router-link to="/most-popular"
                class="h-10 py-2 border-b-2 border-transparent text-base font-normal text-slate-600">
                {{ $t('Most Popular') }}
            </router-link>

            <div class="w-[0px] h-4 border border-slate-200"></div>

            <router-link to="/best-deal"
                class="h-10 py-2 border-b-2 border-transparent text-base font-normal text-slate-600">
                {{ $t('Best Deal') }}
            </router-link>

            <div class="w-[0px] h-4 border border-slate-200"></div>

            <router-link to="/contact-us"
                class="h-10 py-2 border-b-2 border-transparent text-base font-normal text-slate-600">
                {{ $t('Contact') }}
            </router-link>
        </div>

        <div class="flex items-center">
            <div class="relative overflow-hidden grow w-[310px] hidden md:block">
                <input type="text" v-model="search" :placeholder="$t('Search product')"
                    class="px-2 py-3 block rounded-lg border border-slate-200 focus:border-primary w-full placeholder:text-gray-400 outline-none text-base font-normal leading-normal" @keyup.enter="searchProducts()">
                <button
                    class="bg-primary-600 h-full w-14 border-none absolute right-0 top-0 rounded-r-lg flex items-center justify-center"
                    @click="searchProducts()">
                    <MagnifyingGlassIcon class="w-6 h-6 text-white" />
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { MagnifyingGlassIcon } from '@heroicons/vue/24/solid'
import { useMaster } from '../stores/MasterStore'

const route = useRoute();
const router = useRouter();
const open = ref(false);
const master = useMaster();

const search = ref('');

watch(() => route.path, () => {
    mobileMenuOpen.value = false;
    if (route.path == '/products') {
       search.value = master.search
    }else{
        search.value = ''
    }
});

onMounted(() => {
    if (route.path == '/products') {
        search.value = master.search
    }else{
        search.value = ''
    }
});

const mobileMenuOpen = ref(false);

const searchProducts = () => {
    master.search = search.value
    if (route.path != '/products') {
        search.value = '';
    }
    router.push({ name: 'products' })
}
</script>

<style scoped>
.router-link-active {
    @apply border-b-2 border-primary text-primary
}
</style>
