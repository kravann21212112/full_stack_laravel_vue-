<template>
  <div>
    <!-- Hero -->
    <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white py-24 px-4 text-center">
      <p class="text-amber-400 text-sm font-semibold uppercase tracking-widest mb-3">New Arrivals 2025</p>
      <h1 class="text-5xl font-bold mb-4 leading-tight">Shop the Best<br><span class="text-amber-400">Products Online</span></h1>
      <p class="text-gray-400 mb-8 text-lg">Discover thousands of products across all categories.</p>
      <div class="flex justify-center gap-3">
        <router-link to="/products" class="bg-amber-500 text-white px-7 py-3 rounded-xl font-semibold hover:bg-amber-600 transition">
          Shop Now
        </router-link>
        <router-link to="/register" class="border border-white/30 text-white px-7 py-3 rounded-xl font-semibold hover:bg-white/10 transition">
          Join Free
        </router-link>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
      <!-- Categories -->
      <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse Categories</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <router-link v-for="cat in categories" :key="cat.id"
            :to="'/products?category_id=' + cat.id"
            class="bg-white rounded-xl p-5 text-center border border-gray-200 hover:border-amber-400 hover:shadow-md transition group">
            <div class="text-3xl mb-2">{{ catIcon(cat.name) }}</div>
            <p class="font-semibold text-gray-800 group-hover:text-amber-600">{{ cat.name }}</p>
          </router-link>
        </div>
      </div>

      <!-- Featured Products -->
      <div>
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-2xl font-bold text-gray-900">Featured Products</h2>
          <router-link to="/products" class="text-amber-500 hover:text-amber-600 text-sm font-medium">View All →</router-link>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
          <div v-for="product in products" :key="product.id"
               class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition group">
            <div class="overflow-hidden h-48 bg-gray-100">
              <img :src="product.image_url || 'https://placehold.co/400x300?text=' + product.name"
                   class="w-full h-full object-cover group-hover:scale-105 transition duration-300" :alt="product.name">
            </div>
            <div class="p-4">
              <span class="text-xs text-amber-600 font-medium bg-amber-50 px-2 py-0.5 rounded-full">{{ product.category?.name }}</span>
              <h3 class="font-semibold text-gray-900 mt-2 truncate">{{ product.name }}</h3>
              <div class="flex items-center justify-between mt-3">
                <span class="text-lg font-bold text-gray-900">${{ product.price }}</span>
                <router-link :to="'/products/' + product.id"
                             class="text-sm bg-gray-900 text-white px-3 py-1.5 rounded-lg hover:bg-gray-700 transition">
                  View
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'

const products   = ref([])
const categories = ref([])

const icons = { Electronics: '📱', Clothing: '👕', Books: '📚', 'Home & Garden': '🏡' }
function catIcon(name) { return icons[name] || '🛒' }

onMounted(async () => {
  const [p, c] = await Promise.all([api.get('/products'), api.get('/categories')])
  products.value   = p.data.data.slice(0, 8)
  categories.value = c.data
})
</script>
