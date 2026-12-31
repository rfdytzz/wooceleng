import api from "@/lib/api";
import { defineStore } from "pinia";
import { ref } from "vue";
import router from "@/router";

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null)
    const isLoading = ref(false)
    const message = ref('')
    const errorMessage = ref('')

    const fetchUser = async () => {
        try {
            const res = await api.get('/me')

            user.value = res.data.data
        } catch (error) {
            console.log(error.response?.data?.message)
            localStorage.removeItem('token')
            user.value = null
        }
    }

    const login = async (data) => {
        isLoading.value = true
        message.value = ''
        errorMessage.value = ''

        try {
            const res = await api.post('/login', data)

            message.value = res.data.message
            localStorage.setItem('token', res.data.token)
            user.value = res.data.data

            if (user.value.role === 'admin') {
                router.push('/admin')
            } else {
                router.push('/')
            }
        } catch (error) {
            errorMessage.value = error.response?.data?.message
        } finally {
            isLoading.value = false
        }
    }

    const logout = async () => {
        isLoading.value = true
        message.value = ''
        errorMessage.value = ''

        try {
            const res = await api.post('/logout')

            message.value = res.data.message
            localStorage.removeItem('token')
            router.push('/login')
        } catch (error) {
            errorMessage.value = error?.response?.data?.message
        } finally {
            isLoading.value = false
        }
    }

    const register = async (data) => {
        isLoading.value = true
        message.value = ''
        errorMessage.value = ''

        try {
            const res = await api.post('/register', data)

            message.value = res.data.message
            router.push('/login')
        } catch (error) {
            errorMessage.value = error?.response?.data?.message
        } finally {
            isLoading.value = false
        }
    }

    return { 
        user,
        isLoading,
        message,
        errorMessage,
        fetchUser,
        login,
        logout,
        register
    }
})