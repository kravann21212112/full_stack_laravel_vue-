<template>
  <div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <div v-if="success" class="bg-green-50 border border-green-200 rounded-2xl p-8 text-center">
      <div class="text-5xl mb-4">✅</div>
      <h2 class="text-2xl font-bold text-green-800 mb-2">Order Placed Successfully!</h2>
      <p class="text-green-600 mb-6">Thank you for your purchase. We'll process it shortly.</p>
      <router-link to="/orders" class="bg-gray-900 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-gray-700 transition">
        View My Orders
      </router-link>
    </div>

    <div v-else class="grid md:grid-cols-3 gap-6">
      <!-- Form -->
      <div class="md:col-span-2">
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
          <h2 class="font-bold text-gray-900 mb-5">Delivery Information</h2>
          <div v-if="error" class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-3 mb-4 text-sm">⚠️ {{ error }}</div>
          <form @submit.prevent="checkout">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Delivery Address</label>
              <textarea v-model="address" rows="4" required
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100 resize-none"
                        placeholder="Street, City, Country, ZIP code..."></textarea>
            </div>
            <button type="submit"
                    class="w-full bg-amber-500 text-white py-3.5 rounded-xl font-bold text-base hover:bg-amber-600 transition">
              Place Order — ${{ total }}
            </button>
          </form>
        </div>
      </div>

      <!-- Summary -->
      <div>
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
          <h3 class="font-bold text-gray-900 mb-4">Order Summary</h3>
          <div class="space-y-3 mb-4">
            <div v-for="item in cartItems" :key="item.id" class="flex justify-between text-sm">
              <span class="text-gray-600 truncate pr-2">{{ item.product.name }} × {{ item.quantity }}</span>
              <span class="font-medium text-gray-900 shrink-0">${{ (item.product.price * item.quantity).toFixed(2) }}</span>
            </div>
          </div>
          <div class="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900">
            <span>Total</span>
            <span class="text-lg">${{ total }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../api'

const address   = ref('')
const cartItems = ref([])
const error     = ref('')
const success   = ref(false)

const total = computed(() =>
  cartItems.value.reduce((sum, i) => sum + i.product.price * i.quantity, 0).toFixed(2)
)

onMounted(async () => {
  const res = await api.get('/cart')
  cartItems.value = res.data
})

async function checkout() {
  error.value = ''
  try {
    await api.post('/checkout', { address: address.value })
    success.value = true
  } catch (e) {
    error.value = e.response?.data?.message || 'Checkout failed. Please try again.'
  }
}
</script>
