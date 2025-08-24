<template>
    <div>
        <!-- Payment with reward point modal-->
        <TransitionRoot as="template" :show="props.show">
            <Dialog as="div" class="relative z-10" @close="$emit('close')">
                <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0"
                    enter-to="opacity-100" leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-50 transition-opacity" />
                </TransitionChild>
                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                        <TransitionChild as="template" enter="ease-out duration-300"
                            enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200"
                            leave-from="opacity-100 translate-y-0 sm:scale-100"
                            leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                            <DialogPanel
                                class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all my-8 md:my-0 w-full sm:max-w-lg md:max-w-xl lg:max-w-3xl">
                                <div class="bg-white p-5 sm:p-8 relative">
                                    <!-- close button -->
                                    <div class="w-9 h-9 bg-slate-100 rounded-[32px] absolute top-4 right-4 flex justify-center items-center cursor-pointer"
                                        @click="$emit('close')">
                                        <XMarkIcon class="w-6 h-6 text-slate-600" />
                                    </div>
                                    <!-- end close button -->

                                    <div class="text-slate-950 text-lg sm:text-2xl font-medium leading-loose">{{ $t('Payment With Reward Point') }}</div>

                                    <!-- Client ID -->
                                    <div class="grid grid-cols-7 mt-3">
                                        <div class="col-span-2 flex items-center">
                                            <label
                                                class="text-slate-700 text-base font-normal leading-normal mb-2 block">
                                                {{ $t('Client Id') }} <span class="text-red-500">*</span>
                                            </label>
                                        </div>

                                        <div class="col-span-5">
                                            <input type="text" v-model="formData.client_id"
                                                :placeholder="$t('Client Id')"
                                                class="text-base font-normal w-full p-3 placeholder:text-slate-400 rounded-lg border  focus:border-primary outline-none"
                                                :class="errors && errors?.client_id ? 'border-red-500' : 'border-slate-200'">
                                            <span v-if="errors && errors?.client_id" class="text-red-500 text-sm">{{
                                                errors?.client_id[0] }}</span>
                                        </div>
                                    </div>

                                    <!-- Bank Name -->
                                    <div class="grid grid-cols-7 mt-3">
                                        <div class="col-span-2 flex items-center">
                                            <label
                                                class="text-slate-700 text-base font-normal leading-normal mb-2 block">
                                                {{ $t('Bank Name') }} <span class="text-red-500">*</span>
                                            </label>
                                        </div>

                                        <div class="col-span-5">
                                            <input type="text" v-model="formData.bank_name"
                                                :placeholder="$t('Bank Name')"
                                                class="text-base font-normal w-full p-3 placeholder:text-slate-400 rounded-lg border  focus:border-primary outline-none"
                                                :class="errors && errors?.bank_name ? 'border-red-500' : 'border-slate-200'">
                                            <span v-if="errors && errors?.bank_name" class="text-red-500 text-sm">{{
                                                errors?.bank_name[0] }}</span>
                                        </div>
                                    </div>

                                    <!-- Card Holder Name -->
                                    <div class="grid grid-cols-7 mt-3">
                                        <div class="col-span-2 flex items-center">
                                            <label
                                                class="text-slate-700 text-base font-normal leading-normal mb-2 block">
                                                {{ $t('Card Holder Name') }} <span class="text-red-500">*</span>
                                            </label>
                                        </div>

                                        <div class="col-span-5">
                                            <input type="text" v-model="formData.card_holder_name"
                                                :placeholder="$t('Card Holder Name')"
                                                class="text-base font-normal w-full p-3 placeholder:text-slate-400 rounded-lg border  focus:border-primary outline-none"
                                                :class="errors && errors?.card_holder_name ? 'border-red-500' : 'border-slate-200'">
                                            <span v-if="errors && errors?.card_holder_name" class="text-red-500 text-sm">{{
                                                errors?.card_holder_name[0] }}</span>
                                        </div>
                                    </div>

                                    <!-- Card Holder Phone -->
                                    <div class="grid grid-cols-7 mt-3">
                                        <div class="col-span-2 flex items-center">
                                            <label
                                                class="text-slate-700 text-base font-normal leading-normal mb-2 block">
                                                {{ $t('Card Holder Phone No.') }} <span class="text-red-500">*</span>
                                            </label>
                                        </div>

                                        <div class="col-span-5">
                                            <input type="text" v-model="formData.card_holder_phone"
                                                :placeholder="$t('Card Holder Phone')"
                                                class="text-base font-normal w-full p-3 placeholder:text-slate-400 rounded-lg border  focus:border-primary outline-none"
                                                :class="errors && errors?.card_holder_phone ? 'border-red-500' : 'border-slate-200'">
                                            <span v-if="errors && errors?.card_holder_phone" class="text-red-500 text-sm">{{
                                                errors?.card_holder_phone[0] }}</span>
                                        </div>
                                    </div>

                                    <!-- save button -->
                                    <button
                                        class="px-6 py-4 bg-primary mt-8 rounded-[10px] text-white text-base font-medium w-full"
                                        @click="savePaymentWithRewardInfo">
                                        {{ $t('Save') }}
                                    </button>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </Dialog>
        </TransitionRoot>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Dialog, DialogPanel, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { XMarkIcon } from '@heroicons/vue/24/outline';
import { useAuth } from '../stores/AuthStore';
import axios from 'axios';

const authStore = useAuth();

const props = defineProps({
    show: Boolean,
});

const formData = defineModel({
    type: Object,
    required: true,
});

const errors = ref(null);

const emit = defineEmits(['close', 'save']);

const savePaymentWithRewardInfo = () => {
    axios.post('/payment-with-reward', formData.value, {
        headers: {
            'Authorization': authStore.token
        }
    }).then((response) => {
        emit('close');
    }).catch((error) => {
        errors.value = error.response.data.errors;
    })
}
</script>
