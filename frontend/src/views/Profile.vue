<template>
  <div class="min-h-screen flex items-center justify-center p-6">
    <div class="glass-card p-8 max-w-2xl w-full fade-in">
      <!-- 导航栏 -->
      <nav class="flex justify-between items-center mb-8">
        <router-link to="/" class="inline-flex items-center text-gray-600 hover:text-gray-800 transition-colors">
          <el-icon class="mr-1"><ArrowLeft /></el-icon>
          返回首页
        </router-link>
        <button @click="handleLogout" class="btn-secondary">
          <el-icon class="mr-1"><SwitchButton /></el-icon>
          退出登录
        </button>
      </nav>

      <!-- 标题 -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
          个人中心
        </h1>
        <p class="text-gray-600">管理您的个人资料</p>
      </div>

      <!-- 用户信息卡片 -->
      <div class="glass-card p-6 mb-8" v-if="userInfo.username">
        <div class="flex items-center gap-4 mb-4">
          <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
            <el-icon :size="32" color="white"><UserFilled /></el-icon>
          </div>
          <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ userInfo.username }}</h2>
            <p class="text-gray-500">{{ userInfo.email }}</p>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-gray-200">
          <div>
            <p class="text-sm text-gray-500">注册时间</p>
            <p class="font-semibold text-gray-800">{{ formatDate(userInfo.created_at) }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">最后更新</p>
            <p class="font-semibold text-gray-800">{{ formatDate(userInfo.updated_at) }}</p>
          </div>
        </div>
      </div>

      <!-- 编辑资料表单 -->
      <div class="glass-card p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
          <el-icon class="mr-2"><Edit /></el-icon>
          编辑资料
        </h3>

        <el-form :model="formData" :rules="rules" ref="formRef" label-position="top" size="large">
          <el-form-item label="邮箱" prop="email">
            <el-input 
              v-model="formData.email" 
              placeholder="请输入邮箱"
              prefix-icon="Message"
              clearable
            />
          </el-form-item>

          <el-divider content-position="left">修改密码（可选）</el-divider>

          <el-form-item label="当前密码" prop="currentPassword">
            <el-input 
              v-model="formData.currentPassword" 
              type="password" 
              placeholder="如需修改密码，请输入当前密码"
              prefix-icon="Lock"
              show-password
            />
          </el-form-item>

          <el-form-item label="新密码" prop="newPassword">
            <el-input 
              v-model="formData.newPassword" 
              type="password" 
              placeholder="请输入新密码（至少6位）"
              prefix-icon="Lock"
              show-password
            />
          </el-form-item>

          <el-form-item>
            <button 
              @click.prevent="handleUpdate" 
              :disabled="loading"
              class="btn-primary w-full"
            >
              <el-icon v-if="loading" class="is-loading mr-2"><Loading /></el-icon>
              {{ loading ? '保存中...' : '保存修改' }}
            </button>
          </el-form-item>
        </el-form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import { ArrowLeft, SwitchButton, UserFilled, Edit, Loading } from '@element-plus/icons-vue'
import apiClient from '@/utils/api'

const router = useRouter()
const formRef = ref(null)
const loading = ref(false)
const userInfo = ref({})

const formData = reactive({
  email: '',
  currentPassword: '',
  newPassword: ''
})

const validateNewPassword = (rule, value, callback) => {
  if (value && value.length < 6) {
    callback(new Error('新密码长度至少6个字符'))
  } else {
    callback()
  }
}

const rules = {
  email: [
    { required: true, message: '请输入邮箱', trigger: 'blur' },
    { type: 'email', message: '请输入正确的邮箱格式', trigger: 'blur' }
  ],
  currentPassword: [],
  newPassword: [{ validator: validateNewPassword, trigger: 'blur' }]
}

const fetchUserInfo = async () => {
  try {
    const response = await apiClient.get('/profile.php')
    if (response.success) {
      userInfo.value = response.data
      formData.email = response.data.email
    }
  } catch (error) {
    console.error('Failed to fetch user info:', error)
  }
}

const handleUpdate = async () => {
  if (!formRef.value) return

  await formRef.value.validate(async (valid) => {
    if (!valid) return

    // 如果填写了新密码，必须填写当前密码
    if (formData.newPassword && !formData.currentPassword) {
      ElMessage.warning('修改密码时，请输入当前密码')
      return
    }

    loading.value = true
    try {
      const response = await apiClient.put('/profile.php', {
        email: formData.email,
        currentPassword: formData.currentPassword,
        newPassword: formData.newPassword
      })

      if (response.success) {
        ElMessage.success(response.message || '资料更新成功！')
        
        // 更新本地存储
        const user = JSON.parse(localStorage.getItem('user') || '{}')
        user.email = formData.email
        localStorage.setItem('user', JSON.stringify(user))
        
        // 清空密码字段
        formData.currentPassword = ''
        formData.newPassword = ''
        
        // 重新加载用户信息
        await fetchUserInfo()
      }
    } catch (error) {
      console.error('Update error:', error)
    } finally {
      loading.value = false
    }
  })
}

const handleLogout = () => {
  localStorage.removeItem('token')
  localStorage.removeItem('user')
  ElMessage.success('退出登录成功')
  router.push('/login')
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleString('zh-CN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(() => {
  fetchUserInfo()
})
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
