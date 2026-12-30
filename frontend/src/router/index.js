import Login from '@/pages/auth/Login.vue'
import Register from '@/pages/auth/Register.vue'
import Index from '@/pages/Index.vue'
import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/login', component: Login, meta: { guest:true } },
    { path: '/register', component: Register, meta: { guest:true } },
    
    { path: '/', component: Index, meta: { auth:true, role: 'user' } },
  ],
})

export default router
