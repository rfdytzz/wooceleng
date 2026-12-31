<script setup lang="ts">
import { ArrowLeft, Target, CalendarDays, Wallet, TrendingUp, Pencil, Trash2, Plus, Loader2 } from '@lucide/vue'
import { calculatePrecentage, estimateGoal, formatCurrency, formatDateTime } from '@/utils/format'
import { storeToRefs } from 'pinia';
import { useGoalStore } from '@/stores/goal';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { formatDate } from '@/utils/format';
import Navbar from '@/components/navigation/Navbar.vue';
import { useTransactionStore } from '@/stores/transaction';
import ModalTransaction from '@/components/transaaction/ModalTransaction.vue';
import ModalGoalEdit from '@/components/goal/ModalGoalEdit.vue';

const route = useRoute()
const goalId = route.params.id

const goalStore = useGoalStore()
const { goal, isLoading } = storeToRefs(goalStore)

const isPageLoading = computed(() => {
    return goalStore.isLoading
})

const transactionRef = ref(null)
const handleOpenTransaction = () => {
    transactionRef.value?.openModal()
}

const goalRef = ref(false)
const handleOpenGoalEdit = () => {
    goalRef.value?.openModal()
}

const remaining = computed(() => {
    const target = goal.value.target
    const amount = goal.value.amount
    return target - amount
})

onMounted(() => {
    goalStore.fetchGoal(goalId)
})
</script>

<template>
    <Navbar />

    <div v-if="isPageLoading" class="w-full h-[calc(100vh-10rem)] flex items-center justify-center">
        <Loader2 class="animate-spin size-10"/>
    </div>
    <div v-else class="min-h-screen">
        <main class="max-w-5xl mx-auto p-5">
            <router-link to="/" class="flex items-center gap-2 text-sm text-gray-500 hover:text-blue-700 mb-5 w-fit">
                <ArrowLeft class="size-4" />
                Kembali ke daftar target
            </router-link>

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h1 class="text-2xl font-bold">{{ goal.title }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ goal.description }}</p>
                </div>

                <div class="flex items-center gap-2">
                    <button @click="handleOpenGoalEdit"
                        class="flex items-center gap-2 px-3 py-2 border border-gray-200 bg-white hover:bg-gray-100 rounded-md text-sm">
                        <Pencil class="size-4" />
                        Edit
                    </button>
                    <button @click="goalStore.deleteGoal(goalId)"
                        class="flex items-center gap-2 px-3 py-2 border border-red-600 text-white hover:bg-red-700 transition duration-100 bg-red-600 rounded-md text-sm">
                        <Trash2 v-if="!isLoading" class="size-4" />
                        <Loader2 v-else class="size-4 animate-spin" />
                        Hapus
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <div class="col-span-2 flex flex-col gap-5">
                    <div class="bg-white border border-gray-200 rounded-md overflow-hidden">
                        <div class="aspect-video overflow-hidden">
                            <img :src="`http://localhost:8000/storage/${goal.thumbnail}`" alt="PlayStation 5 Pro"
                                class="w-full h-full object-cover">
                        </div>

                        <div class="p-5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500">Dibuat pada {{ formatDate(goal.created_at) }}</span>
                            </div>

                            <div class="mt-5">
                                <div class="flex justify-between items-center text-sm mb-2">
                                    <span class="text-gray-500">Progress tabungan</span>
                                    <strong class="text-blue-700">{{ calculatePrecentage(goal?.amount, goal?.target) }}%</strong>
                                </div>
                                <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-700 rounded-full" :style="{ width: `${calculatePrecentage(goal?.amount, goal?.target)}%` }"></div>
                                </div>
                                <div class="flex justify-between mt-2 text-sm">
                                    <span class="font-semibold">{{ formatCurrency(goal.amount) }}</span>
                                    <span class="text-gray-500">{{ formatCurrency(goal.target) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-md p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="font-bold text-lg">Riwayat Tabungan</h3>
                                <p class="text-xs text-gray-500">Daftar setoran yang telah dilakukan.</p>
                            </div>
                            <button v-if="goal.amount !== goal.target" @click="handleOpenTransaction"
                                class="flex items-center gap-2 px-3 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm rounded-md">
                                <Plus class="size-4" />
                                Tambah Transaksi
                            </button>
                        </div>

                        <div v-if="goal?.transactions?.length > 0" class="divide-y divide-gray-100">
                            <div v-for="item in goal.transactions" class="flex items-center justify-between py-3">
                                <div>
                                    <p class="font-medium text-sm">{{ item.note }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ formatDateTime(item.created_at) }}</p>
                                </div>
                                <strong class="text-green-600 text-sm" v-if="item.type === 'in'">+ {{ formatCurrency(item.nominal) }}</strong>
                                <strong class="text-red-600 text-sm" v-if="item.type === 'out'">- {{ formatCurrency(item.nominal) }}</strong>
                            </div>
                        </div>
                        <div v-else class="flex items-center justify-center h-30">
                            <p class="mt-1 text-xs text-gray-500 max-w-md">
                                Semua riwayat pemasukan dan pengeluaranmu akan tercatat di sini.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-5">
                    <div class="bg-white border border-gray-200 rounded-md p-4">
                        <h3 class="font-bold mb-4">Informasi Tabungan</h3>

                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-3">
                                <div>
                                    <p class="text-xs text-gray-500">Target Nominal</p>
                                    <strong class="text-sm">{{ formatCurrency(goal.target) }}</strong>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div>
                                    <p class="text-xs text-gray-500">Frekuensi</p>
                                    <strong class="text-sm">{{ formatCurrency(goal.nominal) }} / 
                                        <span v-if="goal.frequency === 'daily'">Hari</span>
                                        <span v-if="goal.frequency === 'weekly'">Minggu</span>
                                        <span v-if="goal.frequency === 'monthly'">Bulan</span>
                                    </strong>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div>
                                    <p class="text-xs text-gray-500">Sisa Target</p>
                                    <strong class="text-sm">{{ formatCurrency(remaining) }} </strong>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div>
                                    <p class="text-xs text-gray-500">Estimasi Tercapai</p>
                                    <strong class="text-sm">{{ estimateGoal(goal.nominal, goal.amount, goal.target) }}
                                        <span v-if="goal.frequency === 'daily'">Hari</span>
                                        <span v-if="goal.frequency === 'weekly'">Minggu</span>
                                        <span v-if="goal.frequency === 'monthly'">Bulan</span>
                                        lagi
                                    </strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-700 text-white rounded-md p-5">
                        <p class="text-sm text-white/70">Total terkumpul</p>
                        <h3 class="text-2xl font-bold mt-1">
                            {{ formatCurrency(goal.amount) }}
                        </h3>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <ModalTransaction :id="goalId" ref="transactionRef"/>
    <ModalGoalEdit :id="goalId" ref="goalRef"/>
</template>