<script setup lang="ts">
import ModalCreate from '@/components/user/ModalCreate.vue';
import { formatCurrency } from '@/utils/format';
import { useGoalStore } from '@/stores/goal';
import { ChevronDown, ListSortAscending, Loader2, LogOut, SortAscIcon, X, Target, Currency } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';
import Navbar from '@/components/navigation/Navbar.vue';
import ModalGoal from '@/components/transaaction/ModalGoal.vue';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute()
const router = useRouter()

const goalStore = useGoalStore()
const { goals, isLoading, message, errorMessage } = storeToRefs(goalStore)

const goalRef = ref(false)
const openModalGoal = () => {
    goalRef.value?.openModal()
}

const sort = ref('latest')

const handleSort = async () => {
    router.push(`/?sort=${sort.value}`)

    await goalStore.fetchGoals(sort.value)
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
            <select v-model="sort" name="" id="" class="p-2 bg-gray-100 border border-gray-200 rounded-sm focus:outline-0">
                <option value="latest">Terbaru</option>
                <option value="longest">Terlama</option>
                <option value="largest">Terbesar</option>
                <option value="smallest">Terkecil</option>
            </select>
            <button @click="handleSort"
                class="flex items-center gap-2 px-3 py-2 border border-gray-200 bg-white hover:bg-gray-100 rounded-md text-sm">
                    Terapkan
            </button>
        </div>
        <div class="flex items-center gap-2">
            <button @click="openModalGoal" class="py-2 px-3 bg-blue-700 rounded-md text-white hover:bg-blue-800 transition duration-100">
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
                <strong class="text-[18px] flex items-center gap-2">{{ item.title }} <span v-if="item.amount === item.target" class="flex items-center justify-center py-0.5 px-1 rounded-md bg-green-200 text-green-700 text-[9px]">selesai</span></strong>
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

    <ModalGoal ref="goalRef"/>
</template>