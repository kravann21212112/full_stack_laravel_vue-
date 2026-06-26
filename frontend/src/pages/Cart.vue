<template>
  <div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    <div v-if="loading" class="text-center py-20 text-gray-400">Loading cart...</div>

    <div v-else-if="items.length === 0" class="text-center py-24 text-gray-400">
      <div class="text-6xl mb-4">🛒</div>
      <p class="text-lg font-medium mb-2">Your cart is empty</p>
      <router-link to="/products" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-700 transition">
        Continue Shopping
      </router-link>
    </div>

    <div v-else class="grid md:grid-cols-3 gap-6">
      <div class="md:col-span-2 space-y-3">
        <div v-for="item in items" :key="item.id"
             class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-4">
          <img :src="item.product.image_url || 'https://placehold.co/80x80?text=?'"
               class="w-20 h-20 object-cover rounded-lg bg-gray-100 shrink-0">
          <div class="flex-1 min-w-0">
            <p class="text-xs text-amber-600 font-medium">{{ item.product.category?.name }}</p>
            <h3 class="font-semibold text-gray-900 truncate">{{ item.product.name }}</h3>
            <p class="text-gray-500 text-sm">${{ item.product.price }} each</p>
          </div>
          <div class="flex items-center gap-2 border border-gray-200 rounded-lg px-2 py-1">
            <button @click="updateQty(item, item.quantity - 1)"
                    class="w-7 h-7 flex items-center justify-center text-gray-500 hover:text-gray-900 text-lg">−</button>
            <span class="w-6 text-center font-semibold text-sm">{{ item.quantity }}</span>
            <button @click="updateQty(item, item.quantity + 1)"
                    class="w-7 h-7 flex items-center justify-center text-gray-500 hover:text-gray-900 text-lg">+</button>
          </div>
          <p class="font-bold text-gray-900 min-w-16 text-right">${{ (item.product.price * item.quantity).toFixed(2) }}</p>
          <button @click="remove(item)" class="text-gray-300 hover:text-red-500 transition text-xl">✕</button>
        </div>
      </div>

      <div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 sticky top-20">
          <h3 class="font-bold text-gray-900 mb-4">Order Summary</h3>
          <div class="space-y-2 text-sm text-gray-600 mb-4">
            <div class="flex justify-between">
              <span>Subtotal ({{ items.length }} items)</span>
              <span>${{ total }}</span>
            </div>
            <div class="flex justify-between">
              <span>Shipping</span>
              <span class="text-green-600 font-medium">Free</span>
            </div>
          </div>
          <div class="border-t border-gray-100 pt-4 flex justify-between font-bold text-gray-900 mb-5">
            <span>Total</span>
            <span class="text-xl">${{ total }}</span>
          </div>
          <router-link to="/checkout"
                       class="block w-full bg-amber-500 text-white text-center py-3 rounded-xl font-semibold hover:bg-amber-600 transition">
            Proceed to Checkout
          </router-link>
          <router-link to="/products" class="block text-center text-sm text-gray-500 mt-3 hover:text-gray-700">
            Continue Shopping
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../api'

const items   = ref([])
const loading = ref(true)
const total   = computed(() =>
  items.value.reduce((sum, i) => sum + i.product.price * i.quantity, 0).toFixed(2)
)

onMounted(async () => {
  try {
    const res = await api.get('/cart')
    items.value = res.data
  } finally {
    loading.value = false
  }
})

async function updateQty(item, qty) {
  if (qty < 1) return
  await api.put(`/cart/${item.id}`, { quantity: qty })
  item.quantity = qty
}

async function remove(item) {
  await api.delete(`/cart/${item.id}`)
  items.value = items.value.filter(i => i.id !== item.id)
}
</script>
