<template>
  <div class="min-h-screen flex items-center justify-center p-6">
    <div class="glass-card p-10 max-w-4xl w-full fade-in">
      <!-- 导航栏 -->
      <nav class="flex justify-between items-center mb-12">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
          PHP CRM 系统
        </h1>
        <div class="flex gap-4">
          <template v-if="isLoggedIn">
            <span class="text-gray-700 font-medium flex items-center gap-2">
              <el-icon><User /></el-icon>
              {{ user.username }}
            </span>
            <router-link v-if="user.is_admin" to="/admin" class="btn-secondary">
              后台管理
            </router-link>
            <router-link to="/profile" class="btn-secondary">
              个人中心
            </router-link>
            <button @click="handleLogout" class="btn-secondary">
              退出登录
            </button>
          </template>
          <template v-else>
            <router-link to="/login" class="btn-secondary">
              登录
            </router-link>
            <router-link to="/register" class="btn-primary">
              注册
            </router-link>
          </template>
        </div>
      </nav>

      <!-- 系统介绍 -->
      <div class="text-center space-y-8">
        <div class="space-y-4">
          <h2 class="text-5xl font-bold text-gray-800 mb-4">
            欢迎来到会员管理系统
          </h2>
          <p class="text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto">
            基于现代化技术栈打造的全栈会员管理系统，支持用户注册、登录、个人资料管理和后台管理功能
          </p>
        </div>

        <!-- 功能特性 -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
          <div class="glass-card p-6 card-hover">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <el-icon :size="32" color="white"><UserFilled /></el-icon>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">会员注册</h3>
            <p class="text-gray-600">快速注册账号，加密存储密码，邮箱验证</p>
          </div>

          <div class="glass-card p-6 card-hover">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <el-icon :size="32" color="white"><Lock /></el-icon>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">安全登录</h3>
            <p class="text-gray-600">JWT 令牌认证，支持用户名或邮箱登录</p>
          </div>

          <div class="glass-card p-6 card-hover">
            <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <el-icon :size="32" color="white"><Setting /></el-icon>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">后台管理</h3>
            <p class="text-gray-600">会员列表查看、账号启用/禁用、删除管理</p>
          </div>
        </div>

        <!-- 技术栈展示 -->
        <div class="mt-16 pt-8 border-t border-gray-200">
          <h3 class="text-2xl font-bold text-gray-800 mb-6">技术栈</h3>
          <div class="flex flex-wrap justify-center gap-3">
            <span class="px-4 py-2 bg-gradient-to-r from-green-400 to-emerald-500 text-white rounded-full font-medium shadow-md">Vue 3</span>
            <span class="px-4 py-2 bg-gradient-to-r from-blue-400 to-cyan-500 text-white rounded-full font-medium shadow-md">Tailwind CSS</span>
            <span class="px-4 py-2 bg-gradient-to-r from-indigo-400 to-blue-500 text-white rounded-full font-medium shadow-md">Element Plus</span>
            <span class="px-4 py-2 bg-gradient-to-r from-purple-400 to-violet-500 text-white rounded-full font-medium shadow-md">PHP 8.2</span>
            <span class="px-4 py-2 bg-gradient-to-r from-orange-400 to-amber-500 text-white rounded-full font-medium shadow-md">MySQL 8.0</span>
            <span class="px-4 py-2 bg-gradient-to-r from-gray-400 to-slate-500 text-white rounded-full font-medium shadow-md">Docker</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { User, UserFilled, Lock, Setting } from '@element-plus/icons-vue'

const router = useRouter()
const isLoggedIn = ref(false)
const user = ref({})

onMounted(() => {
  const token = localStorage.getItem('token')
  const userData = localStorage.getItem('user')
  
  if (token && userData) {
    isLoggedIn.value = true
    user.value = JSON.parse(userData)
  }
})

const handleLogout = () => {
  localStorage.removeItem('token')
  localStorage.removeItem('user')
  isLoggedIn.value = false
  user.value = {}
  ElMessage.success('退出登录成功')
  router.push('/login')
}
</script>

<style scoped>
/* 组件级样式 */
</style>
