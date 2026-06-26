<template>
  <div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">My Orders</h1>
    <p class="text-gray-500 mb-8">{{ orders.length }} orders placed</p>

    <div v-if="loading" class="text-center py-20 text-gray-400">Loading orders...</div>

    <div v-else-if="orders.length === 0" class="text-center py-24 text-gray-400">
      <div class="text-6xl mb-4">📦</div>
      <p class="text-lg font-medium mb-2">No orders yet</p>
      <router-link to="/products" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-700 transition">
        Start Shopping
      </router-link>
    </div>

    <div v-else>
      <div v-for="order in orders" :key="order.id" class="bg-white rounded-2xl border border-gray-200 mb-4 overflow-hidden">
        <div class="flex flex-wrap justify-between items-center px-5 py-4 bg-gray-50 border-b border-gray-200">
          <div>
            <span class="font-bold text-gray-900">Order #{{ order.id }}</span>
            <span class="text-gray-400 text-sm ml-3">{{ formatDate(order.created_at) }}</span>
          </div>
          <div class="flex items-center gap-3">
            <span class="font-bold text-gray-900">${{ order.total }}</span>
            <span :class="statusClass(order.status)" class="text-xs px-3 py-1 rounded-full font-medium border">
              {{ ucfirst(order.status) }}
            </span>
          </div>
        </div>
        <div class="px-5 py-4 space-y-3">
          <div v-for="item in order.items" :key="item.id" class="flex justify-between items-center text-sm">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-gray-100 rounded-lg overflow-hidden shrink-0">
                <img :src="item.product?.image_url || 'https://placehold.co/40x40?text=?'"
                     class="w-full h-full object-cover">
              </div>
              <span class="text-gray-700">{{ item.product?.name }}
                <span class="text-gray-400">× {{ item.quantity }}</span>
              </span>
            </div>
            <span class="font-medium">${{ (item.price * item.quantity).toFixed(2) }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'

const orders  = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const res = await api.get('/orders')
    orders.value = res.data
  } finally {
    loading.value = false
  }
})

function formatDate(d) {
  return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}
function ucfirst(s) { return s.charAt(0).toUpperCase() + s.slice(1) }
function statusClass(s) {
  return {
    pending:    'bg-yellow-50 text-yellow-700 border-yellow-200',
    processing: 'bg-blue-50 text-blue-700 border-blue-200',
    completed:  'bg-green-50 text-green-700 border-green-200',
    cancelled:  'bg-red-50 text-red-600 border-red-200',
  }[s] || 'bg-gray-50 text-gray-600 border-gray-200'
}
</script>
