<template>
  <div class="max-w-5xl mx-auto px-4 py-10">
    <!-- Loading -->
    <div v-if="!product" class="flex justify-center items-center py-32 text-gray-400">
      <div class="text-center">
        <div class="text-5xl mb-4">⏳</div>
        <p>Loading product...</p>
      </div>
    </div>

    <template v-else>
      <!-- Breadcrumb -->
      <div class="text-sm text-gray-400 mb-6 flex items-center gap-2">
        <router-link to="/" class="hover:text-gray-600">Home</router-link> /
        <router-link to="/products" class="hover:text-gray-600">Products</router-link> /
        <span class="text-gray-700">{{ product.name }}</span>
      </div>

      <div class="grid md:grid-cols-2 gap-10 mb-12">
        <!-- Image -->
        <div class="bg-gray-100 rounded-2xl overflow-hidden">
          <img :src="product.image_url || `https://placehold.co/600x500?text=${product.name}`"
               class="w-full h-96 object-cover">
        </div>

        <!-- Info -->
        <div>
          <span class="text-xs text-amber-600 font-medium bg-amber-50 px-3 py-1 rounded-full">{{ product.category?.name }}</span>
          <h1 class="text-3xl font-bold text-gray-900 mt-3 mb-2">{{ product.name }}</h1>

          <!-- Stars -->
          <div class="flex items-center gap-2 mb-4">
            <div class="flex text-amber-400 text-lg">
              <span v-for="s in 5" :key="s">{{ s <= avgRating ? '★' : '☆' }}</span>
            </div>
            <span class="text-sm text-gray-500">({{ product.reviews?.length }} reviews)</span>
          </div>

          <p class="text-3xl font-bold text-gray-900 mb-4">${{ product.price }}</p>
          <p class="text-gray-500 leading-relaxed mb-5">{{ product.description }}</p>

          <span :class="product.stock > 0 ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-600 border-red-200'"
                class="text-sm px-3 py-1 rounded-full border font-medium inline-block mb-6">
            {{ product.stock > 0 ? `✓ In Stock (${product.stock} available)` : '✗ Out of Stock' }}
          </span>

          <div class="flex gap-3 mb-3">
            <button @click="addToCart" :disabled="product.stock === 0"
                    class="flex-1 bg-gray-900 text-white py-3 rounded-xl font-semibold hover:bg-gray-700 transition disabled:opacity-50 flex items-center justify-center gap-2">
              🛒 Add to Cart
            </button>
            <button @click="addToWishlist"
                    class="px-5 py-3 rounded-xl border border-gray-300 hover:bg-gray-50 transition text-xl">
              ♡
            </button>
          </div>

          <!-- Feedback message -->
          <div v-if="message" :class="message.includes('login') ? 'bg-red-50 text-red-600 border-red-200' : 'bg-green-50 text-green-700 border-green-200'"
               class="border rounded-xl p-3 text-sm font-medium">
            {{ message }}
          </div>
        </div>
      </div>

      <!-- Reviews -->
      <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Customer Reviews ({{ product.reviews?.length }})</h2>

        <!-- Write review -->
        <div v-if="isLoggedIn" class="bg-gray-50 rounded-xl p-5 mb-6">
          <h3 class="font-semibold text-gray-800 mb-3">Write a Review</h3>
          <div class="flex gap-1 mb-3">
            <button v-for="s in 5" :key="s" @click="reviewForm.rating = s"
                    class="text-3xl transition" :class="s <= reviewForm.rating ? 'text-amber-400' : 'text-gray-200'">★</button>
          </div>
          <textarea v-model="reviewForm.comment" rows="3"
                    placeholder="Share your experience..."
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm mb-3 focus:outline-none focus:border-amber-400 resize-none"></textarea>
          <button @click="submitReview" :disabled="submittingReview"
                  class="bg-gray-900 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-gray-700 transition disabled:opacity-50">
            {{ submittingReview ? 'Submitting...' : 'Submit Review' }}
          </button>
        </div>
        <div v-else class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 text-sm text-amber-700">
          <router-link to="/login" class="font-semibold underline">Login</router-link> to write a review.
        </div>

        <div v-if="product.reviews?.length === 0" class="text-gray-400 text-center py-6">No reviews yet. Be the first!</div>
        <div v-for="review in product.reviews" :key="review.id" class="border-b border-gray-100 py-4 last:border-0">
          <div class="flex items-center justify-between mb-1">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-sm font-bold text-gray-600">
                {{ review.user?.name?.charAt(0).toUpperCase() }}
              </div>
              <span class="font-semibold text-gray-800">{{ review.user?.name }}</span>
            </div>
            <span class="text-amber-400">{{ '★'.repeat(review.rating) }}{{ '☆'.repeat(5 - review.rating) }}</span>
          </div>
          <p class="text-gray-600 text-sm pl-11">{{ review.comment }}</p>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../api'

const route           = useRoute()
const product         = ref(null)
const message         = ref('')
const submittingReview = ref(false)
const isLoggedIn      = computed(() => !!localStorage.getItem('token'))
const reviewForm      = ref({ rating: 5, comment: '' })
const avgRating       = computed(() => {
  if (!product.value?.reviews?.length) return 0
  return Math.round(product.value.reviews.reduce((s, r) => s + r.rating, 0) / product.value.reviews.length)
})

async function fetchProduct() {
  const res = await api.get(`/products/${route.params.id}`)
  product.value = res.data
}

onMounted(fetchProduct)

async function addToCart() {
  if (!isLoggedIn.value) return message.value = '⚠ Please login first.'
  try {
    await api.post('/cart', { product_id: product.value.id, quantity: 1 })
    message.value = '✓ Added to cart!'
  } catch { message.value = '⚠ Already in cart.' }
  setTimeout(() => message.value = '', 3000)
}

async function addToWishlist() {
  if (!isLoggedIn.value) return message.value = '⚠ Please login first.'
  try {
    await api.post('/wishlist', { product_id: product.value.id })
    message.value = '✓ Added to wishlist!'
  } catch { message.value = '⚠ Already in wishlist.' }
  setTimeout(() => message.value = '', 3000)
}

async function submitReview() {
  submittingReview.value = true
  try {
    await api.post(`/products/${product.value.id}/reviews`, reviewForm.value)
    await fetchProduct()
    reviewForm.value = { rating: 5, comment: '' }
  } finally {
    submittingReview.value = false
  }
}
</script>
