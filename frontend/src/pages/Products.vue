<template>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">All Products</h1>
    <p class="text-gray-500 mb-8">{{ total }} products found</p>

    <div class="flex flex-col md:flex-row gap-8">
      <!-- Sidebar -->
      <aside class="w-full md:w-56 shrink-0">
        <div class="bg-white rounded-xl border border-gray-200 p-4 sticky top-20">
          <h3 class="font-semibold text-gray-900 mb-4">Filters</h3>
          <div class="mb-4">
            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider block mb-2">Search</label>
            <input v-model="search" @input="debouncedLoad" placeholder="Search products..."
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-amber-400">
          </div>
          <div>
            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider block mb-2">Category</label>
            <div class="space-y-1">
              <button @click="categoryId = ''; load()"
                      :class="['w-full text-left px-3 py-1.5 rounded-lg text-sm transition',
                               !categoryId ? 'bg-amber-50 text-amber-700 font-medium' : 'text-gray-600 hover:bg-gray-100']">
                All Categories
              </button>
              <button v-for="c in categories" :key="c.id" @click="categoryId = c.id; load()"
                      :class="['w-full text-left px-3 py-1.5 rounded-lg text-sm transition',
                               categoryId == c.id ? 'bg-amber-50 text-amber-700 font-medium' : 'text-gray-600 hover:bg-gray-100']">
                {{ c.name }}
              </button>
            </div>
          </div>
        </div>
      </aside>

      <!-- Grid -->
      <div class="flex-1">
        <!-- Loading skeleton -->
        <div v-if="loading" class="grid grid-cols-2 md:grid-cols-3 gap-5">
          <div v-for="i in 6" :key="i" class="bg-white rounded-xl border border-gray-200 overflow-hidden animate-pulse">
            <div class="h-48 bg-gray-200"></div>
            <div class="p-4 space-y-2">
              <div class="h-3 bg-gray-200 rounded w-1/3"></div>
              <div class="h-4 bg-gray-200 rounded w-2/3"></div>
              <div class="h-4 bg-gray-200 rounded w-1/4"></div>
            </div>
          </div>
        </div>

        <!-- Empty -->
        <div v-else-if="products.length === 0" class="text-center py-20 text-gray-400">
          <div class="text-6xl mb-4">🔍</div>
          <p class="text-lg">No products found.</p>
          <button @click="search=''; categoryId=''; load()" class="mt-4 text-amber-600 text-sm hover:underline">
            Clear filters
          </button>
        </div>

        <!-- Products -->
        <div v-else class="grid grid-cols-2 md:grid-cols-3 gap-5">
          <div v-for="product in products" :key="product.id"
               class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition group">
            <div class="overflow-hidden h-48 bg-gray-100">
              <img :src="product.image_url || `https://placehold.co/400x300?text=${product.name}`"
                   class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </div>
            <div class="p-4">
              <span class="text-xs text-amber-600 font-medium bg-amber-50 px-2 py-0.5 rounded-full">{{ product.category?.name }}</span>
              <h3 class="font-semibold text-gray-900 mt-2 mb-1 truncate">{{ product.name }}</h3>
              <div class="flex items-center justify-between mt-3">
                <span class="text-lg font-bold">${{ product.price }}</span>
                <router-link :to="'/products/' + product.id"
                             class="text-sm bg-gray-900 text-white px-3 py-1.5 rounded-lg hover:bg-gray-700 transition">
                  Details
                </router-link>
              </div>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="lastPage > 1" class="flex justify-center gap-2 mt-8">
          <button v-for="p in lastPage" :key="p" @click="page = p; loadPage()"
                  :class="['w-9 h-9 rounded-lg text-sm font-medium transition',
                           page === p ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50']">
            {{ p }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../api'

const route      = useRoute()
const products   = ref([])
const categories = ref([])
const search     = ref('')
const categoryId = ref('')
const page       = ref(1)
const lastPage   = ref(1)
const total      = ref(0)
const loading    = ref(true)
let   debounce   = null

async function load() {
  page.value = 1
  await loadPage()
}

async function loadPage() {
  loading.value = true
  try {
    const res = await api.get('/products', {
      params: { search: search.value, category_id: categoryId.value, page: page.value }
    })
    products.value = res.data.data
    lastPage.value = res.data.last_page
    total.value    = res.data.total
  } finally {
    loading.value = false
  }
}

function debouncedLoad() {
  clearTimeout(debounce)
  debounce = setTimeout(load, 400)
}

// Watch for category_id query param from Home page
watch(() => route.query.category_id, (val) => {
  categoryId.value = val || ''
  load()
})

onMounted(async () => {
  categoryId.value = route.query.category_id || ''
  const [cats] = await Promise.all([api.get('/categories'), loadPage()])
  categories.value = cats.data
})
</script>
