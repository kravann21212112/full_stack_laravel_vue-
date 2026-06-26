<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <router-link to="/" class="text-2xl font-bold text-gray-900">Shop<span class="text-amber-500">Zone</span></router-link>
        <p class="text-gray-500 mt-2">Welcome back! Sign in to your account.</p>
      </div>
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
        <div v-if="error" class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-3 mb-5 text-sm">
          ⚠️ {{ error }}
        </div>
        <form @submit.prevent="login" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
            <input v-model="form.email" type="email" required autofocus
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400"
                   placeholder="you@example.com">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <input v-model="form.password" type="password" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400"
                   placeholder="••••••••">
          </div>
          <button type="submit" :disabled="loading"
                  class="w-full bg-gray-900 text-white py-3 rounded-xl font-semibold hover:bg-gray-700 transition disabled:opacity-50">
            {{ loading ? 'Signing in...' : 'Sign In' }}
          </button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-5">
          Don't have an account?
          <router-link to="/register" class="text-amber-600 font-semibold hover:text-amber-700">Register free</router-link>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'

const router  = useRouter()
const form    = ref({ email: '', password: '' })
const error   = ref('')
const loading = ref(false)

async function login() {
  error.value   = ''
  loading.value = true
  try {
    const res = await api.post('/login', form.value)
    localStorage.setItem('token', res.data.token)
    localStorage.setItem('user', JSON.stringify(res.data.user))
    router.push('/')
  } catch (e) {
    error.value = e.response?.data?.message ||
                  Object.values(e.response?.data?.errors || {})[0]?.[0] ||
                  'Login failed. Check your credentials.'
  } finally {
    loading.value = false
  }
}
</script>
