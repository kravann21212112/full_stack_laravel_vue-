<template>
  <div class="min-h-screen bg-gray-50 flex flex-col">
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
      <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
        <router-link to="/" class="flex items-center gap-2 font-bold text-xl text-gray-900">
          <span class="text-2xl">🛍️</span>
          Shop<span class="text-amber-500">Zone</span>
        </router-link>

        <div class="flex items-center gap-1">
          <router-link to="/products" class="px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">
            Products
          </router-link>
          <template v-if="isLoggedIn">
            <router-link to="/wishlist" class="px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">♡ Wishlist</router-link>
            <router-link to="/cart" class="px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">🛒 Cart</router-link>
            <router-link to="/orders" class="px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">Orders</router-link>
            <router-link to="/profile" class="px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">{{ userName }}</router-link>
            <button @click="logout" class="ml-2 px-4 py-2 rounded-lg text-sm bg-red-50 text-red-600 hover:bg-red-100 transition">Logout</button>
          </template>
          <template v-else>
            <router-link to="/login" class="px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">Login</router-link>
            <router-link to="/register" class="ml-1 px-4 py-2 rounded-lg text-sm bg-amber-500 text-white hover:bg-amber-600 font-medium transition">Register</router-link>
          </template>
        </div>
      </div>
    </nav>

    <main class="flex-1">
      <router-view @login="refreshAuth" />
    </main>

    <footer class="bg-gray-900 text-gray-400 text-center text-sm py-6">
      © {{ new Date().getFullYear() }} ShopZone. All rights reserved.
    </footer>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import api from './api'

const router = useRouter()
const route  = useRoute()

const isLoggedIn = ref(!!localStorage.getItem('token'))
const userName   = ref(getUserName())

function getUserName() {
  const u = localStorage.getItem('user')
  return u ? JSON.parse(u).name : ''
}

function refreshAuth() {
  isLoggedIn.value = !!localStorage.getItem('token')
  userName.value   = getUserName()
}

// refresh navbar on every route change
watch(() => route.path, () => refreshAuth())

async function logout() {
  await api.post('/logout').catch(() => {})
  localStorage.removeItem('token')
  localStorage.removeItem('user')
  refreshAuth()
  router.push('/login')
}
</script>
