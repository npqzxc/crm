<template>
  <div class="min-h-screen p-6">
    <div class="max-w-7xl mx-auto fade-in">
      <!-- 导航栏 -->
      <nav class="glass-card p-6 mb-6 flex justify-between items-center">
        <div class="flex items-center gap-4">
          <router-link to="/" class="inline-flex items-center text-gray-600 hover:text-gray-800 transition-colors">
            <el-icon class="mr-1"><ArrowLeft /></el-icon>
            返回首页
          </router-link>
          <div class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            后台管理
          </div>
        </div>
        <button @click="handleLogout" class="btn-secondary">
          <el-icon class="mr-1"><SwitchButton /></el-icon>
          退出登录
        </button>
      </nav>

      <!-- 统计卡片 -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="glass-card p-6 card-hover">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 mb-2">总会员数</p>
              <p class="text-3xl font-bold text-gray-800">{{ pagination.total }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center">
              <el-icon :size="32" color="white"><User /></el-icon>
            </div>
          </div>
        </div>

        <div class="glass-card p-6 card-hover">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 mb-2">启用账号</p>
              <p class="text-3xl font-bold text-green-600">{{ activeCount }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center">
              <el-icon :size="32" color="white"><SuccessFilled /></el-icon>
            </div>
          </div>
        </div>

        <div class="glass-card p-6 card-hover">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 mb-2">禁用账号</p>
              <p class="text-3xl font-bold text-red-600">{{ inactiveCount }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center">
              <el-icon :size="32" color="white"><CircleCloseFilled /></el-icon>
            </div>
          </div>
        </div>
      </div>

      <!-- 会员列表 -->
      <div class="glass-card p-6">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-2xl font-bold text-gray-800 flex items-center">
            <el-icon class="mr-2"><Management /></el-icon>
            会员列表
          </h2>
          <button @click="fetchUsers" class="btn-secondary">
            <el-icon class="mr-1"><Refresh /></el-icon>
            刷新
          </button>
        </div>

        <el-table 
          :data="users" 
          style="width: 100%" 
          :loading="loading"
          class="rounded-xl overflow-hidden"
          stripe
        >
          <el-table-column prop="id" label="ID" width="80" />
          <el-table-column prop="username" label="用户名" min-width="120" />
          <el-table-column prop="email" label="邮箱" min-width="200" />
          <el-table-column label="状态" width="100">
            <template #default="{ row }">
              <el-tag :type="row.status === 1 ? 'success' : 'danger'" effect="dark">
                {{ row.status === 1 ? '启用' : '禁用' }}
              </el-tag>
            </template>
          </el-table-column>
          <el-table-column prop="created_at" label="注册时间" min-width="180">
            <template #default="{ row }">
              {{ formatDate(row.created_at) }}
            </template>
          </el-table-column>
          <el-table-column label="操作" width="220" fixed="right">
            <template #default="{ row }">
              <div class="flex gap-2">
                <el-button
                  :type="row.status === 1 ? 'warning' : 'success'"
                  size="small"
                  @click="handleToggleStatus(row)"
                >
                  {{ row.status === 1 ? '禁用' : '启用' }}
                </el-button>
                <el-button
                  type="danger"
                  size="small"
                  @click="handleDelete(row)"
                >
                  删除
                </el-button>
              </div>
            </template>
          </el-table-column>
        </el-table>

        <!-- 分页 -->
        <div class="flex justify-center mt-6">
          <el-pagination
            v-model:current-page="currentPage"
            v-model:page-size="pageSize"
            :page-sizes="[10, 20, 50]"
            :total="pagination.total"
            layout="total, sizes, prev, pager, next, jumper"
            @size-change="fetchUsers"
            @current-change="fetchUsers"
            background
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import { 
  ArrowLeft, SwitchButton, User, Management, Refresh,
  SuccessFilled, CircleCloseFilled
} from '@element-plus/icons-vue'
import apiClient from '@/utils/api'

const router = useRouter()
const loading = ref(false)
const users = ref([])
const currentPage = ref(1)
const pageSize = ref(10)
const pagination = ref({
  total: 0,
  page: 1,
  pageSize: 10,
  totalPages: 0
})

const activeCount = computed(() => users.value.filter(u => u.status === 1).length)
const inactiveCount = computed(() => users.value.filter(u => u.status === 0).length)

const fetchUsers = async () => {
  loading.value = true
  try {
    const response = await apiClient.get('/admin/users.php', {
      params: {
        page: currentPage.value,
        pageSize: pageSize.value
      }
    })

    if (response.success) {
      users.value = response.data.users
      pagination.value = response.data.pagination
    }
  } catch (error) {
    console.error('Failed to fetch users:', error)
  } finally {
    loading.value = false
  }
}

const handleToggleStatus = async (user) => {
  const newStatus = user.status === 1 ? 0 : 1
  const actionText = newStatus === 1 ? '启用' : '禁用'

  try {
    await ElMessageBox.confirm(
      `确定要${actionText}用户 "${user.username}" 吗？`,
      '确认操作',
      {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      }
    )

    const response = await apiClient.put('/admin/users.php', {
      userId: user.id,
      status: newStatus
    })

    if (response.success) {
      ElMessage.success(response.message)
      await fetchUsers()
    }
  } catch (error) {
    if (error !== 'cancel') {
      console.error('Toggle status error:', error)
    }
  }
}

const handleDelete = async (user) => {
  try {
    await ElMessageBox.confirm(
      `确定要删除用户 "${user.username}" 吗？此操作不可恢复！`,
      '危险操作',
      {
        confirmButtonText: '确定删除',
        cancelButtonText: '取消',
        type: 'error'
      }
    )

    const response = await apiClient.delete('/admin/users.php', {
      params: { userId: user.id }
    })

    if (response.success) {
      ElMessage.success(response.message)
      await fetchUsers()
    }
  } catch (error) {
    if (error !== 'cancel') {
      console.error('Delete error:', error)
    }
  }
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
  fetchUsers()
})
</script>

<style scoped>
:deep(.el-table) {
  @apply rounded-xl overflow-hidden shadow-lg;
}

:deep(.el-table th.el-table__cell) {
  @apply bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold;
}

:deep(.el-pagination) {
  @apply gap-2;
}

:deep(.el-pagination .btn-prev),
:deep(.el-pagination .btn-next),
:deep(.el-pagination .el-pager li) {
  @apply rounded-lg;
}
</style>
