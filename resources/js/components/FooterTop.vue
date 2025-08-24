<template>
    <div class="px-16 pt-3 pb-2 bg-primary-950 text-white">

        <div class="main-container grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="mt-4 sm:mt-0">
                <div v-if="master.showDownloadApp">
                    <div class="">
                        <img :src="master.footerLogo" class="h-10" loading="lazy" />
                    </div>
                    <div class="text-white text-lg font-medium leading-normal tracking-tight mt-2 lg:mt-0">
                        {{ $t('Download our app') }}
                    </div>

                    <div class="mt-3 lg:mt-0 flex lg:flex-col items-start">
                        <div class="flex justify-start gap-4 mt-3">
                            <button class="border-none w-[119.70px] h-10 py-1 px-2 bg-primary-900 rounded-lg"
                                @click="appStore">
                                <img :src="'/assets/icons/appstoreFooter.svg'" alt="appstore"
                                    class="w-full h-full object-fill" loading="lazy" />
                            </button>
                            <button class="border-none w-[119.70px] h-10 py-1 px-2 bg-primary-900 rounded-lg"
                                @click="playStore">
                                <img :src="'/assets/icons/playstoreFooter.svg'" alt="playstore"
                                    class="w-full h-full object-fill" loading="lazy" />
                            </button>
                        </div>
                    </div>
                    <!-- <div class="justify-end items-center gap-2.5 inline-flex mt-3">
                        <a v-for="socialLink in master.socialLinks" :key="socialLink.name" target="_blank"
                            :href="socialLink.link" class="w-8 h-8 bg-primary-800 rounded-full overflow-hidden">
                            <img :src="socialLink.logo" alt="" class="w-full h-full object-cover">
                        </a>
                    </div> -->
                </div>
            </div>
            <!--===== Quick Links (col-2) =====-->
            <div class="mt-4 sm:mt-0">
                <div class="text-white text-lg font-medium leading-normal tracking-tight border-b pb-2 w-48">
                    {{ $t('Quick Links') }}
                </div>

                <div class="flex flex-col mt-3">
                    <router-link to="/most-popular"
                        class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChevronRightIcon class="w-5 h-5 text-white" />{{ $t('Most Popular') }}
                    </router-link>
                    <router-link to="/best-deal"
                        class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChevronRightIcon class="w-5 h-5 text-white" />{{ $t('Best Deal') }}
                    </router-link>
                    <router-link to="/contact-us"
                        class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChevronRightIcon class="w-5 h-5 text-white" />{{ $t('Contact') }}
                    </router-link>
                </div>
            </div>

            <!--===== Company (col-3) =====-->
            <div class="mt-4 lg:mt-0">
                <div class="text-white text-lg font-medium leading-normal tracking-tight border-b pb-2 w-48">{{
                    $t('Company') }}</div>

                <div class="flex flex-col mt-3">
                    <router-link to="/about-us"
                        class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChevronRightIcon class="w- h-5 text-white" />{{ $t('About us') }}
                    </router-link>
                    <!-- <router-link to="/contact-us"
                        class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChevronRightIcon class="w-5 h-5 text-white" />{{ $t('Contact') }}
                    </router-link> -->
                    <router-link to="/terms-and-conditions"
                        class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChevronRightIcon class="w-5 h-5 text-white" />{{ $t('Terms & Conditions') }}
                    </router-link>
                    <router-link to="/privacy-policy"
                        class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChevronRightIcon class="w-5 h-5 text-white" />{{ $t('Privacy Policy') }}
                    </router-link>
                </div>
            </div>

            <!--===== Company (col-3) =====-->
            <div class="mt-3 lg:mt-0">
                <div class="text-white text-lg font-medium leading-normal tracking-tight border-b pb-2 w-48">{{
                    $t('Contact') }}
                </div>

                <div class="flex flex-col mt-3">
                    <div class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <ChatBubbleBottomCenterTextIcon class="w-8 h-6 text-white" />{{ master.footerDescription }}
                    </div>
                    <div class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <PhoneIcon class="w-5 h-5 text-white" />{{ master.mobile }}
                    </div>
                    <div class="py-2 hover:text-primary text-white text-base font-normal leading-normal flex gap-2">
                        <EnvelopeOpenIcon class="w-5 h-5 text-white" />
                        {{ master.email }}
                    </div>
                </div>
                <!-- <div class="justify-end items-center gap-2.5 inline-flex mt-3">
                    <a v-for="socialLink in master.socialLinks" :key="socialLink.name" target="_blank"
                        :href="socialLink.link" class="w-8 h-8 bg-primary-800 rounded-full overflow-hidden">
                        <img :src="socialLink.logo" alt="" class="w-full h-full object-cover">
                    </a>
                </div> -->
            </div>

        </div>
    </div>
</template>

<script setup>
import { DevicePhoneMobileIcon, EnvelopeIcon, ChevronRightIcon, EnvelopeOpenIcon, PhoneIcon, ChatBubbleBottomCenterTextIcon } from '@heroicons/vue/24/outline';

import { useMaster } from "../stores/MasterStore";
const master = useMaster();

</script>
