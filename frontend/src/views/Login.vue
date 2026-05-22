<template>
  <div class="min-h-screen flex items-center justify-center p-6">
    <div class="glass-card p-8 max-w-md w-full fade-in">
      <!-- 返回首页 -->
      <router-link to="/" class="inline-flex items-center text-gray-600 hover:text-gray-800 mb-6 transition-colors">
        <el-icon class="mr-1"><ArrowLeft /></el-icon>
        返回首页
      </router-link>

      <!-- 标题 -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
          会员登录
        </h1>
        <p class="text-gray-600">欢迎回来，请登录您的账号</p>
      </div>

      <!-- 登录表单 -->
      <el-form :model="formData" :rules="rules" ref="formRef" label-position="top" size="large">
        <el-form-item label="用户名 / 邮箱" prop="identifier">
          <el-input 
            v-model="formData.identifier" 
            placeholder="请输入用户名或邮箱"
            prefix-icon="User"
            clearable
          />
        </el-form-item>

        <el-form-item label="密码" prop="password">
          <el-input 
            v-model="formData.password" 
            type="password" 
            placeholder="请输入密码"
            prefix-icon="Lock"
            show-password
            @keyup.enter="handleLogin"
          />
        </el-form-item>

        <el-form-item>
          <button 
            @click.prevent="handleLogin" 
            :disabled="loading"
            class="btn-primary w-full"
          >
            <el-icon v-if="loading" class="is-loading mr-2"><Loading /></el-icon>
            {{ loading ? '登录中...' : '立即登录' }}
          </button>
        </el-form-item>
      </el-form>

      <!-- 注册链接 -->
      <div class="text-center mt-6">
        <span class="text-gray-600">还没有账号？</span>
        <router-link to="/register" class="text-blue-600 hover:text-blue-700 font-semibold ml-2">
          立即注册
        </router-link>
      </div>

      <!-- 管理员提示 -->
      <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-xl">
        <p class="text-sm text-blue-800">
          <el-icon class="mr-1"><InfoFilled /></el-icon>
          <strong>管理员账号：</strong>admin / 123456
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { ArrowLeft, Loading, InfoFilled } from '@element-plus/icons-vue'
import apiClient from '@/utils/api'

const router = useRouter()
const formRef = ref(null)
const loading = ref(false)

const formData = reactive({
  identifier: '',
  password: ''
})

const rules = {
  identifier: [
    { required: true, message: '请输入用户名或邮箱', trigger: 'blur' }
  ],
  password: [
    { required: true, message: '请输入密码', trigger: 'blur' },
    { min: 6, message: '密码长度至少6个字符', trigger: 'blur' }
  ]
}

const handleLogin = async () => {
  if (!formRef.value) return

  await formRef.value.validate(async (valid) => {
    if (!valid) return

    loading.value = true
    try {
      const response = await apiClient.post('/login.php', {
        identifier: formData.identifier,
        password: formData.password
      })

      if (response.success) {
        // 保存 token 和用户信息
        localStorage.setItem('token', response.data.token)
        localStorage.setItem('user', JSON.stringify(response.data.user))
        
        ElMessage.success(response.message || '登录成功！')
        
        // 根据用户类型跳转
        setTimeout(() => {
          if (response.data.user.is_admin) {
            router.push('/admin')
          } else {
            router.push('/profile')
          }
        }, 1000)
      }
    } catch (error) {
      console.error('Login error:', error)
    } finally {
      loading.value = false
    }
  })
}
</script>

<style scoped>
:deep(.el-form-item__label) {
  @apply font-semibold text-gray-700;
}

:deep(.el-input__wrapper) {
  @apply rounded-xl border-2 shadow-sm;
}

:deep(.el-input__wrapper:hover) {
  @apply border-blue-400;
}
</style>
