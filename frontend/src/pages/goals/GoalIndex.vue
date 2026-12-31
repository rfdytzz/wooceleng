<script setup lang="ts">
import ModalCreate from '@/components/user/ModalCreate.vue';
import { formatCurrency } from '@/utils/format';
import { useGoalStore } from '@/stores/goal';
import { ChevronDown, ListSortAscending, Loader2, LogOut, SortAscIcon, X, Target, Currency } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';
import Navbar from '@/components/navigation/Navbar.vue';


const goalStore = useGoalStore()

const { goals, isLoading, message, errorMessage } = storeToRefs(goalStore)

const isOpen = ref(false)

const closeModal = () => {
    isOpen.value = false
}

const openModal = () => {
    isOpen.value = true
}

const thumbnail = ref(null)
const previewUrl = ref(null)

const handleChange = (event) => {
    const file = event.target.files[0]

    if (!file) return
    thumbnail.value = file
    previewUrl.value = URL.createObjectURL(file)
}

const data = ref({
    title: '',
    description: '',
    nominal: '',
    target: '',
    frequency: ''
})

const handleSubmit = async () => {
    const formData = new FormData()

    if (thumbnail.value) {
        formData.append('thumbnail', thumbnail.value)
    }

    formData.append('title', data.value.title)
    formData.append('description', data.value.description)
    formData.append('nominal', data.value.nominal)
    formData.append('target', data.value.target)
    formData.append('frequency', data.value.frequency)

    const isSuccess = await goalsStore.createGoals(formData)
    if (isSuccess) {
        isOpen.value = false
    }
}

onMounted(() => {
    goalStore.fetchGoals()
})
</script>

<template>
    <Navbar />

    <div class="flex items-center justify-between p-5">
        <div class="flex items-center gap-2">
            <SortAscIcon class="size-5"/>
            <select name="" id="" class="p-2 bg-gray-100 border border-gray-200 rounded-sm focus:outline-0">
                <option value="">Terbaru</option>
                <option value="">Terlama</option>
                <option value="">Terbesar</option>
                <option value="">Terkecil</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button @click="openModal" class="py-2 px-3 bg-blue-700 rounded-md text-white hover:bg-blue-800 transition duration-100">
                + Tambah target
            </button>
        </div>
    </div>
    <div v-if="isLoading" class="h-100 w-full flex items-center justify-center">
        <Loader2 class="size-10 animate-spin"/>
    </div>
    <div v-else class="p-5 grid grid-cols-4 gap-5">
        <div v-for="item in goals" class="border border-gray-200 transition duration-100 rounded-md group bg-white">
            <div class="overflow-hidden aspect-square rounded-t-md">
                <img :src="`http://localhost:8000/storage/${item.thumbnail}`"
                    class="group-hover:scale-107 w-full transition duration-200" alt="">
            </div>
            <div class="flex flex-col p-3">
                <strong class="text-[18px]">{{ item.title }}</strong>
                <div class="flex flex-col mt-2 bg-gray-100 p-2 rounded-md">
                    <div class="flex items-center justify-between text-sm">
                        <span>Terkumpul</span>
                        <span>{{ formatCurrency(item.amount) }}/<strong>{{ formatCurrency(item.target) }}</strong></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span>Frekuensi</span> 
                        <span>{{ formatCurrency(item.nominal) }} 
                            <span v-if="item.frequency === 'daily'" class="text-xs">per hari</span>
                            <span v-if="item.frequency === 'weekly'" class="text-xs">per minggu</span>
                            <span v-if="item.frequency === 'monthly'" class="text-xs">per bulan</span>
                        </span>
                    </div>
                </div>
                <router-link :to="`/goals/${item.id}`"
                    class="p-1.5 bg-blue-700 mt-3 hover:bg-blue-800 transition duration-100 rounded-md  flex items-center justify-center text-white">
                    Detail
                </router-link>
            </div>
        </div>
    </div>

    <div v-if="isOpen" class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-md shadow-xl">
            <form @submit.prevent="handleSubmit" class="px-5 py-7 flex flex-col gap-4">
                <div v-if="errorMessage" class="flex items-center justify-between p-3 text-red-700 bg-red-200 rounded-md">
                    <div class="flex items-center gap-2">
                        <info /> {{ errorMessage }}
                    </div>
                    <X @click="closeMessage"/>
                </div>

                <div class="flex items-center gap-4">
                    <img v-if="previewUrl" :src="previewUrl" class="aspect-square rounded-md size-20 object-cover" alt="">
                    <img v-else src="https://media.istockphoto.com/id/1980276924/vector/no-photo-thumbnail-graphic-element-no-found-or-available-image-in-the-gallery-or-album-flat.jpg?s=612x612&w=0&k=20&c=ZBE3NqfzIeHGDPkyvulUw14SaWfDj2rZtyiKv3toItk=" class="aspect-square rounded-md size-20" alt="">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-medium">Thumbnail</label>
                        <input accept="image/*" @change="handleChange" type="file" placeholder="Contoh: Membeli PlayStation 5"
                            class="w-full p-2 border border-gray-200 rounded-sm focus:outline-none">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Judul Target</label>
                    <input v-model="data.title" type="text" placeholder="Contoh: Membeli PlayStation 5"
                        class="w-full p-2.5 border border-gray-200 rounded-sm focus:outline-none">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Deskripsi</label>
                    <textarea v-model="data.description" rows="2" placeholder="Ceritakan sedikit tentang target tabunganmu..."
                        class="w-full p-2.5 border border-gray-200 rounded-sm resize-none focus:outline-none"></textarea>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex flex-col gap-1.5 flex-1">
                        <label class="text-sm font-medium">Target Nominal</label>
                        <div
                            class="flex items-center border border-gray-200 rounded-sm overflow-hidden">
                            <input v-model="data.target" type="number" min="1" placeholder="0" class="w-full p-2.5 outline-none">
                        </div>
                    </div>
                    <div class="flex flex-col gap-1.5 flex-1">
                        <label class="text-sm font-medium">Nominal Setoran</label>
                        <div
                            class="flex items-center border border-gray-200 rounded-sm overflow-hidden">
                            <input v-model="data.nominal" type="number" min="1" placeholder="0" class="w-full p-2.5 outline-none">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Frekuensi Menabung</label>
                    <select v-model="data.frequency"
                        class="w-full p-2.5 border border-gray-200 rounded-sm focus:outline-none">
                        <option value="">Pilih frekuensi</option>
                        <option value="daily">Harian</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly">Bulanan</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-200">
                    <button type="button" @click="closeModal"
                        class="px-4 py-2 border border-gray-200 hover:bg-gray-100 rounded-md transition duration-100 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" :disabled="loading" :class="loading ? 'bg-blue-800' : 'bg-blue-700'" class="px-4 py-2 rounded-md text-white flex items-center justify-center cursor-pointer hover:bg-blue-800 transition duration-100">
                        <Loader2 v-if="loading" class="animate-spin"/>
                        <span v-else>Tambah</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>