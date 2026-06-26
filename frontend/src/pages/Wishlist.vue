<template>
  <div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">My Wishlist</h1>
    <p class="text-gray-500 mb-8">{{ items.length }} saved items</p>

    <div v-if="loading" class="text-center py-20 text-gray-400">Loading wishlist...</div>

    <div v-else-if="items.length === 0" class="text-center py-24 text-gray-400">
      <div class="text-6xl mb-4">♡</div>
      <p class="text-lg font-medium mb-2">Your wishlist is empty</p>
      <router-link to="/products" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-700 transition">
        Browse Products
      </router-link>
    </div>

    <div v-else class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
      <div v-for="item in items" :key="item.id"
           class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition group">
        <div class="overflow-hidden h-44 bg-gray-100 relative">
          <img :src="item.product.image_url || `https://placehold.co/400x300?text=${item.product.name}`"
               class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
          <button @click="remove(item.product.id)"
                  class="absolute top-2 right-2 w-8 h-8 bg-white rounded-full shadow flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 transition">
            ✕
          </button>
        </div>
        <div class="p-4">
          <span class="text-xs text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">{{ item.product.category?.name }}</span>
          <h3 class="font-semibold text-gray-900 mt-2 truncate text-sm">{{ item.product.name }}</h3>
          <p class="font-bold text-gray-900 mt-1">${{ item.product.price }}</p>
          <div class="flex gap-2 mt-3">
            <button @click="addToCart(item.product)"
                    class="flex-1 text-center bg-amber-500 text-white text-xs py-2 rounded-lg hover:bg-amber-600 transition">
              Add to Cart
            </button>
            <router-link :to="'/products/' + item.product.id"
                         class="flex-1 text-center bg-gray-900 text-white text-xs py-2 rounded-lg hover:bg-gray-700 transition">
              View
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'

const items   = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const res = await api.get('/wishlist')
    items.value = res.data
  } finally {
    loading.value = false
  }
})

async function remove(productId) {
  await api.delete(`/wishlist/${productId}`)
  items.value = items.value.filter(i => i.product.id !== productId)
}

async function addToCart(product) {
  await api.post('/cart', { product_id: product.id, quantity: 1 })
  alert(`${product.name} added to cart!`)
}
</script>
