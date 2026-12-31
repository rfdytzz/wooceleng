import api from "@/lib/api";
import router from "@/router";
import { defineStore } from "pinia";
import { ref } from "vue";

export const useGoalStore = defineStore('goal', () => {
    const goal = ref({})
    const goals = ref([])

    const isLoading = ref(false)
    const message = ref('')
    const errorMessage = ref('')

    const fetchGoals = async (query) => {
        isLoading.value = true

        try { 
            const res = await api.get(`/goals?sort=${query}`)

            goals.value = res.data.data
            return true
        } catch (error) {
            errorMessage.value = error?.response?.data?.message
            return false
        } finally {
            isLoading.value = false
        }
    }

    const fetchGoal = async (id) => {
        isLoading.value = true

        try {
            const res = await api.get(`/goals/${id}`)

            goal.value = res.data.data
            return true
        } catch (error) {
            errorMessage.value = error?.response?.data?.message
            return false
        } finally {
            isLoading.value = false
        }
    }

    const createGoal = async (data) => {
        isLoading.value = true
        message.value = ''
        errorMessage.value = ''

        try {
            const res = await api.post('/goals', data)

            message.value = res.data.message
            await fetchGoals()
            return true
        } catch (error) {
            errorMessage.value = error.response?.data?.message
            return false
        } finally {
            isLoading.value = false
        }
    }

    const updateGoal = async (id, data) => {
        isLoading.value = true
        message.value = ''
        errorMessage.value = ''

        try {
            const res = await api.post(`/goals/${id}`, data)

            message.value = res.data.message
            await fetchGoal(id)
            return true
        } catch (error) {
            errorMessage.value = error.response?.data?.message
            return false
        } finally {
            isLoading.value = false
        }
    }

    const deleteGoal = async (id) => {
        isLoading.value = true
        message.value = ''
        errorMessage.value = ''

        try {
            const confirm = window.confirm('Yakin mau hapus goal ini?')
            if (!confirm) return

            const res = await api.delete(`/goals/${id}`)

            message.value = res.data.message
            router.push('/')
            await fetchGoals()
            return true
        } catch (error) {
            errorMessage.value = error.response?.data?.message
            return false
        } finally {
            isLoading.value = false
        }
    }

    return {
        goal,
        goals,
        isLoading,
        message,
        errorMessage,
        fetchGoals,
        fetchGoal,
        createGoal,
        updateGoal,
        deleteGoal
    }
})