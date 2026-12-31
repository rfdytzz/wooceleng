<script setup lang="ts">
import { useAuthStore } from '@/stores/auth';
import { Info, Loader2, X } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { ref } from 'vue';

const authStore = useAuthStore()
const { isLoading, message, errorMessage } = storeToRefs(authStore)

const data = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
})

const isPassword = ref(false)
const isShow = ref(false)

const closeMessage = () => {
    message.value = ''
    errorMessage.value = ''
}

const btnNext = () => {
    if (!data.value.name || !data.value.email) return
    isPassword.value = true
}
const btnPrev = () => {
    isPassword.value = false
}

const toggeShow = () => {
    isShow.value = !isShow.value
}

const handleSubmit = async () => {
    await authStore.register(data.value)
}
</script>

<template>
    <div class="h-screen w-full grid grid-cols-2">
        <div class="flex flex-col items-start justify-center p-10">
            <div class="font-bold text-6xl">
                Woo<span class="text-blue-700">celeng</span>
            </div>
            <span class="italic text-black/70">Tabungan dengan Tujuan</span>
        </div>
        <div class="flex items-center overflow-y-auto justify-center">
            <div class="px-5 py-10 bg-white border border-gray-200 rounded-xl flex flex-col max-w-md w-md">
                <h1 class="text-4xl font-semibold text-center">Buat akun</h1>
                <form @submit.prevent="handleSubmit" class="flex flex-col mt-5 gap-5">
                    <div v-if="errorMessage" class="flex items-center justify-between p-3 text-red-700 bg-red-200 rounded-md">
                        <div class="flex items-center gap-2">
                            <info /> {{ errorMessage }}
                        </div>
                        <x @click="closeMessage"/>
                    </div>
                    <div v-if="!isPassword" class="flex flex-col gap-5">
                        <div class="flex flex-col gap-2">
                            <label for="">Nama</label>
                            <input required v-model="data.name" type="text" name="" id="" placeholder="Masukkan nama kamu" class="py-3 px-4 focus:ring-blue-700 transition focus:ring-2 duration-100 ring ring-gray-200 focus:outline-0 rounded-md">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="">Email</label>
                            <input required  v-model="data.email" type="text" name="" id="" placeholder="Masukkan email kamu" class="py-3 px-4 focus:ring-blue-700 transition focus:ring-2 duration-100 ring ring-gray-200 focus:outline-0 rounded-md">
                        </div>
                        <button @click="btnNext" :class="!data.name || !data.email ? 'bg-blue-800' : ''" class="p-2.5 bg-blue-700 rounded-md text-white cursor-pointer hover:bg-blue-800 transition duration-100">Lanjut</button>
                    </div>
                    <div v-else class="flex flex-col gap-5">
                        <div class="flex flex-col gap-2">
                            <label for="">Password</label>
                            <input required v-model="data.password" :type="isShow ? 'text' : 'password'" name="" id="" placeholder="Masukkan password kamu" class="py-3 px-4 focus:ring-blue-700 transition focus:ring-2 duration-100 ring ring-gray-200 focus:outline-0 rounded-md">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="">Konfirmasi password</label>
                            <input required v-model="data.password_confirmation" :type="isShow ? 'text' : 'password'"  placeholder="Masukkan password kamu" class="py-3 px-4 focus:ring-blue-700 transition focus:ring-2 duration-100 ring ring-gray-200 focus:outline-0 rounded-md">
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <input @click="toggeShow" type="checkbox" name="toggleShow" id="toggleShow">
                                <label for="toggleShow">Lihat password</label>
                            </div>
                            <button type="button" @click="btnPrev" class="cursor-pointer hover:underline transition duration-100">Kembali</button>
                        </div>
                        <button :disabled="isLoading" :class="isLoading ? 'bg-blue-800' : 'bg-blue-700'" class="p-2.5 rounded-md text-white flex items-center justify-center cursor-pointer hover:bg-blue-800 transition duration-100">
                            <Loader2 v-if="isLoading" class="animate-spin"/>
                            <span v-else>Daftar</span>
                        </button>
                    </div>
                    <span class="flex items-center gap-2 justify-center text-black/60 w-full">sudah memiliki akun? <router-link to="/login" class="hover:underline text-black">Masuk</router-link></span>
                </form>
            </div>
        </div>
    </div>
</template>