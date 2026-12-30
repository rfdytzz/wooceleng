<script setup lang="ts">
import { Check, Info, Loader2, X } from '@lucide/vue';
import { ref } from 'vue';

const loading = ref(false)
</script>

<template>
    <div class="h-screen w-full grid grid-cols-2">
        <div class="flex flex-col items-start justify-center p-10">
            <div class="font-bold text-6xl">
                Woo<span class="text-blue-700">celeng</span>
            </div>
            <span class="italic text-black/70">Tabungan dengan Tujuan</span>
        </div>
        <div class="flex items-center justify-center">
            <div class="px-5 py-10 bg-white border border-gray-200 rounded-xl flex flex-col max-w-md w-md">
                <h1 class="text-4xl font-semibold text-center">Masuk</h1>
                <form action="" class="flex flex-col mt-5 gap-5">
                    <div class="flex items-center justify-between p-3 text-green-700 bg-green-200 rounded-md">
                        <div class="flex items-center gap-2">
                            <Check /> Login successful
                        </div>
                        <X />
                    </div>
                    <div class="flex items-center justify-between p-3 text-red-700 bg-red-200 rounded-md">
                        <div class="flex items-center gap-2">
                            <info /> Incorrect Email or Password
                        </div>
                        <X />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="">Email</label>
                        <input type="email" name="" id="" placeholder="Masukkan email kamu" class="py-3 px-4 focus:ring-blue-700 transition focus:ring-2 duration-100 ring ring-gray-200 focus:outline-0 rounded-md">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="">Password</label>
                        <input type="password" name="" id="" placeholder="Masukkan password kamu" class="py-3 px-4 focus:ring-blue-700 transition focus:ring-2 duration-100 ring ring-gray-200 focus:outline-0 rounded-md">
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="" id="">
                        <label for="">Lihat password</label>
                    </div>
                    <button :disabled="loading" :class="loading ? 'bg-blue-800' : 'bg-blue-700'" class="p-2.5 rounded-md text-white flex items-center justify-center cursor-pointer hover:bg-blue-800 transition duration-100">
                        <Loader2 v-if="loading" class="animate-spin"/>
                        <span v-else>Masuk</span>
                    </button>
                    <span class="flex items-center gap-2 justify-center text-black/60 w-full">belum memiliki akun? <router-link to="/register" class="hover:underline text-black">Daftar</router-link></span>
                </form>
            </div>
        </div>
    </div>
</template>