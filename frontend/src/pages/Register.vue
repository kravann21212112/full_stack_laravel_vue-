<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <router-link to="/" class="text-2xl font-bold text-gray-900">Shop<span class="text-amber-500">Zone</span></router-link>
        <p class="text-gray-500 mt-2">Create your account and start shopping.</p>
      </div>
      <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
        <div v-if="error" class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-3 mb-5 text-sm">
          ⚠️ {{ error }}
        </div>
        <form @submit.prevent="register" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
            <input v-model="form.name" type="text" required autofocus
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400"
                   placeholder="John Doe">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
            <input v-model="form.email" type="email" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400"
                   placeholder="you@example.com">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <input v-model="form.password" type="password" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400"
                   placeholder="Min. 6 characters">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
            <input v-model="form.password_confirmation" type="password" required
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400"
                   placeholder="••••••••">
          </div>
          <button type="submit" :disabled="loading"
                  class="w-full bg-amber-500 text-white py-3 rounded-xl font-semibold hover:bg-amber-600 transition disabled:opacity-50">
            {{ loading ? 'Creating account...' : 'Create Account' }}
          </button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-5">
          Already have an account?
          <router-link to="/login" class="text-amber-600 font-semibold hover:text-amber-700">Sign in</router-link>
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
const form    = ref({ name: '', email: '', password: '', password_confirmation: '' })
const error   = ref('')
const loading = ref(false)

async function register() {
  error.value   = ''
  loading.value = true
  try {
    const res = await api.post('/register', form.value)
    localStorage.setItem('token', res.data.token)
    localStorage.setItem('user', JSON.stringify(res.data.user))
    router.push('/')
  } catch (e) {
    error.value = Object.values(e.response?.data?.errors || {})[0]?.[0] ||
                  e.response?.data?.message || 'Registration failed.'
  } finally {
    loading.value = false
  }
}
</script>
