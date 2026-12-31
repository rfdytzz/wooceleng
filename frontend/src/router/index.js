import Dashboard from '@/pages/admin/Dashboard.vue'
import Login from '@/pages/auth/Login.vue'
import Register from '@/pages/auth/Register.vue'
import Forbidden from '@/pages/errors/Forbidden.vue'
import GoalDetail from '@/pages/goals/GoalDetail.vue'
import Index from '@/pages/goals/GoalIndex.vue'
import { useAuthStore } from '@/stores/auth'
import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/login', component: Login, meta: { guest:true } },
    { path: '/register', component: Register, meta: { guest:true } },
    
    { path: '/', component: Index, meta: { auth:true, role: 'user' } },
    { path: '/goals/:id', component: GoalDetail, meta: { auth:true, role: 'user' } },
    
    { path: '/admin', component: Dashboard, meta: { auth:true, role: 'admin' } },

    { path: '/forbidden', component: Forbidden, meta: { auth:true } },
  ],
})

router.beforeEach(async (to) => {
  const token = localStorage.getItem('token')
  const auth = useAuthStore()

  if (token && !auth.user) {
    await auth.fetchUser()
  }

  if (to.meta.guest && auth.user) {
    return auth.user.role === 'admin' ? '/admin' : '/'
  }

  if (to.meta.auth && !auth.user) {
    return '/login'
  }

  if (to.meta.role && to.meta.role !== auth.user.role) {
    return '/forbidden'
  }
})

export default router
