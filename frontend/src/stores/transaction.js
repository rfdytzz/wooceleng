import api from "@/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";
import { useGoalStore } from "./goal";

export const useTransactionStore = defineStore('transaction', () => {
    const goalStore = useGoalStore()

    const isLoading = ref(false)
    const message = ref('')
    const errorMessage = ref('')

    const createTransaction = async (data) => {
        isLoading.value = true
        message.value = ''
        errorMessage.value = ''

        try {
            const res = await api.post('/transactions', data)

            message.value = res.data.message
            goalStore.fetchGoal(data.goal_id)
            return true
        } catch (error) {
            errorMessage.value = error?.response?.data?.message
            return false
        } finally {
            isLoading.value = false
        }
    }

    return {
        isLoading,
        message,
        errorMessage,
        createTransaction
    }
})