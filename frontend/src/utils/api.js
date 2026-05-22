import axios from 'axios'
import { ElMessage } from 'element-plus'

// 创建 axios 实例
const apiClient = axios.create({
    baseURL: '/api',
    timeout: 10000,
    headers: {
        'Content-Type': 'application/json'
    }
})

// 请求拦截器
apiClient.interceptors.request.use(
    config => {
        // 从 localStorage 获取 token
        const token = localStorage.getItem('token')
        if (token) {
            config.headers.Authorization = `Bearer ${token}`
        }
        return config
    },
    error => {
        console.error('Request error:', error)
        return Promise.reject(error)
    }
)

// 响应拦截器
apiClient.interceptors.response.use(
    response => {
        return response.data
    },
    error => {
        if (error.response) {
            const { status, data } = error.response

            switch (status) {
                case 401:
                    ElMessage.error(data.message || '未授权，请先登录')
                    localStorage.removeItem('token')
                    localStorage.removeItem('user')
                    setTimeout(() => {
                        window.location.href = '/login'
                    }, 1500)
                    break
                case 403:
                    ElMessage.error(data.message || '权限不足')
                    break
                case 404:
                    ElMessage.error(data.message || '请求的资源不存在')
                    break
                case 500:
                    ElMessage.error(data.message || '服务器错误，请稍后重试')
                    break
                default:
                    ElMessage.error(data.message || '请求失败')
            }
        } else if (error.request) {
            ElMessage.error('网络错误，请检查网络连接')
        } else {
            ElMessage.error('请求配置错误')
        }

        return Promise.reject(error)
    }
)

export default apiClient
