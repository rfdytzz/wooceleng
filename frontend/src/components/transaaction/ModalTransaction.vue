<script setup lang="ts">
import { useTransactionStore } from '@/stores/transaction';
import { Info, Loader2, X } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { ref } from 'vue';

const props = defineProps({
    id: Number,
    required: true
})

const transactionStore = useTransactionStore()
const { isLoading, message, errorMessage } = storeToRefs(transactionStore)

const isOpen = ref(false)

const openModal = () => {
    isOpen.value = true
}

const closeModal = () => {
    isOpenTransaction.value = false
}

defineExpose({
    openModal,
    closeModal
})

const data = ref({
    goal_id: props.id,
    nominal: '',
    note: '',
    type: ''
})

const handleSubmit = async () => {
    const isSuccess = await transactionStore.createTransaction(data.value)
    
    if (isSuccess) {
        isOpen.value = false
        data.value.nominal = ''
        data.value.note = ''
        data.value.type = ''
    }
}
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-md shadow-xl">
            <form @submit.prevent="handleSubmit" class="px-5 py-7 flex flex-col gap-4">
                <div v-if="errorMessage" class="flex items-center justify-between p-3 text-red-700 bg-red-200 rounded-md">
                    <div class="flex items-center gap-2">
                        <Info /> {{ errorMessage }}
                    </div>
                    <X @click="closeMessage"/>
                </div>

                <div class="flex flex-col gap-1.5 flex-1">                 
                    <label class="text-sm font-medium">Nominal</label>
                    <div
                        class="flex items-center border border-gray-200 rounded-sm overflow-hidden">
                        <input v-model="data.nominal" type="number" min="1" placeholder="0" class="w-full p-2.5 outline-none">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Note</label>
                    <textarea v-model="data.note" rows="2" placeholder="Catatan transaksi..."
                        class="w-full p-2.5 border border-gray-200 rounded-sm resize-none focus:outline-none"></textarea>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Tipe transaksi</label>
                    <select v-model="data.type"
                        class="w-full p-2.5 border border-gray-200 rounded-sm focus:outline-none">
                        <option value="">Pilih tipe</option>
                        <option value="in">Menabung</option>
                        <option value="out">Mengambil</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-gray-200">
                    <button type="button" @click="closeModal"
                        class="px-4 py-2 border border-gray-200 hover:bg-gray-100 rounded-md transition duration-100 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" :disabled="isLoading" :class="isLoading ? 'bg-blue-800' : 'bg-blue-700'" class="px-4 py-2 rounded-md text-white flex items-center justify-center cursor-pointer hover:bg-blue-800 transition duration-100">
                        <Loader2 v-if="isLoading" class="animate-spin"/>
                        <span v-else>Tambah</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>