import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/views/Home.vue'
import Login from '@/views/Login.vue'
import Register from '@/views/Register.vue'
import Profile from '@/views/Profile.vue'
import Admin from '@/views/Admin.vue'

const routes = [
    {
        path: '/',
        name: 'Home',
        component: Home,
        meta: { title: '首页 - PHP CRM' }
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { title: '登录 - PHP CRM' }
    },
    {
        path: '/register',
        name: 'Register',
        component: Register,
        meta: { title: '注册 - PHP CRM' }
    },
    {
        path: '/profile',
        name: 'Profile',
        component: Profile,
        meta: { title: '个人中心 - PHP CRM', requiresAuth: true }
    },
    {
        path: '/admin',
        name: 'Admin',
        component: Admin,
        meta: { title: '后台管理 - PHP CRM', requiresAuth: true, requiresAdmin: true }
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

// 路由守卫
router.beforeEach((to, from, next) => {
    // 设置页面标题
    document.title = to.meta.title || 'PHP CRM'

    const token = localStorage.getItem('token')
    const user = JSON.parse(localStorage.getItem('user') || '{}')

    // 需要登录的页面
    if (to.meta.requiresAuth && !token) {
        next('/login')
        return
    }

    // 需要管理员权限的页面
    if (to.meta.requiresAdmin && !user.is_admin) {
        next('/')
        return
    }

    next()
})

export default router
