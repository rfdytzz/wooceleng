<script setup lang="ts">
import { useAuthStore } from '@/stores/auth';
import { ChevronDown, Loader2, LogOut } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { ref } from 'vue';

const authStore = useAuthStore()
const { user, isLoading} = storeToRefs(authStore)

const isDrop = ref(false)
const toggleDrop = () => {
    isDrop.value = !isDrop.value
}
</script>

<template>
    <header class="flex items-center justify-between p-5">
        <div class="flex flex-col items-start justify-center">
            <div class="font-bold text-3xl">
                Woo<span class="text-blue-700">celeng</span>
            </div>
            <span class="italic text-black/70 text-xs">Tabungan dengan Tujuan</span>
        </div>
        <div class="flex flex-col items-end relative">
            <div @click="toggleDrop" class="flex items-center gap-2 cursor-pointer">
                <div class="h-9 w-9 rounded-full bg-blue-700 text-white flex items-center justify-center">
                    {{ user.name.charAt(0) }}
                </div>
                <span>{{ user.name }}</span>
                <ChevronDown class="size-5" />
            </div>
            <div v-if="isDrop" class="bg-white absolute border border-gray-200 top-12 w-50 rounded-md">
                <button @click="authStore.logout()"
                    class="flex cursor-pointer items-center py-2 px-3 gap-2 transition duration-100 hover:bg-gray-100 rounded-md w-full">
                    <Loader2 v-if="isLoading" class="size-5 animate-spin" />
                    <LogOut v-else class="size-5" />Logout
                </button>
            </div>
        </div>
    </header>
</template>