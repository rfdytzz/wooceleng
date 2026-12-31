<script setup lang="ts">
import { useGoalStore } from '@/stores/goal';
import { Info, Loader2, X } from '@lucide/vue';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';

const props = defineProps({
    id: [Number, String],
    required: true
})

const goalStore = useGoalStore()
const { goal, isLoading, message, errorMessage } = storeToRefs(goalStore)

const thumbnail = ref(null)
const previewUrl = ref(null)

const handleChange = (event) => {
    const file = event.target.files[0]

    if (!file) return
    thumbnail.value = file
    previewUrl.value = URL.createObjectURL(file)
}

const isOpen = ref(false)

const closeModal = () => {
    isOpen.value = false
}

const openModal = () => {
    isOpen.value = true
}

const closeMessage = () => {
    message.value = ''
    errorMessage.value = ''
}


const data = ref({
    title: '',
    description: '',
    nominal: '',
    target: '',
    frequency: ''
})

defineExpose({
    openModal,
    closeModal
})

const handleSubmit = async () => {
    const formData = new FormData()

    if (thumbnail.value) {
        formData.append('thumbnail', thumbnail)
    }

    formData.append('_method', 'PUT')
    formData.append('title', data.value.title)
    formData.append('description', data.value.description)
    formData.append('nominal', data.value.nominal)
    formData.append('target', data.value.target)
    formData.append('frequency', data.value.frequency)

    const isSuccess = await goalStore.updateGoal(props.id, formData)
    if (isSuccess) {
        closeModal()
    }
}

onMounted(async () => {
    await goalStore.fetchGoal(props.id)

    data.value = ({
        title: goal.value.title,
        description: goal.value.description,
        nominal: goal.value.nominal,
        target: goal.value.target,
        frequency: goal.value.frequency
    })
})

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

                <div class="flex items-center gap-4">
                    <img v-if="previewUrl" :src="previewUrl" class="aspect-square rounded-md size-20 object-cover" alt="">
                    <img v-else :src="`http://localhost:8000/storage/${goal.thumbnail}`" class="aspect-square rounded-md size-20" :alt="goal.name">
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
                    <button type="submit" :disabled="isLoading" :class="isLoading ? 'bg-blue-800' : 'bg-blue-700'" class="px-4 py-2 rounded-md text-white flex items-center justify-center cursor-pointer hover:bg-blue-800 transition duration-100">
                        <Loader2 v-if="isLoading" class="animate-spin"/>
                        <span v-else>Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>