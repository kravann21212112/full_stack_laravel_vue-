<template>
  <div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Profile</h1>

    <!-- Profile Info -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-5">
      <h2 class="font-bold text-gray-900 mb-5 flex items-center gap-2">
        <span class="text-xl">👤</span> Personal Information
      </h2>
      <div v-if="profileMsg" class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-3 mb-4 text-sm">
        ✓ {{ profileMsg }}
      </div>
      <form @submit.prevent="updateProfile" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
          <input v-model="profile.name" type="text" required
                 class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
          <input v-model="profile.email" type="email" required
                 class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
        </div>
        <button type="submit"
                class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-700 transition">
          Save Changes
        </button>
      </form>
    </div>

    <!-- Change Password -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
      <h2 class="font-bold text-gray-900 mb-5 flex items-center gap-2">
        <span class="text-xl">🔒</span> Change Password
      </h2>
      <div v-if="passMsg" :class="passError ? 'bg-red-50 border-red-200 text-red-600' : 'bg-green-50 border-green-200 text-green-700'"
           class="border rounded-xl p-3 mb-4 text-sm">
        {{ passError ? '⚠️' : '✓' }} {{ passMsg }}
      </div>
      <form @submit.prevent="changePassword" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Password</label>
          <input v-model="passwords.current_password" type="password" required
                 class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
          <input v-model="passwords.password" type="password" required
                 class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password</label>
          <input v-model="passwords.password_confirmation" type="password" required
                 class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100">
        </div>
        <button type="submit"
                class="bg-gray-900 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-700 transition">
          Update Password
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'

const profile    = ref({ name: '', email: '' })
const passwords  = ref({ current_password: '', password: '', password_confirmation: '' })
const profileMsg = ref('')
const passMsg    = ref('')
const passError  = ref(false)

onMounted(async () => {
  const res = await api.get('/profile')
  profile.value = { name: res.data.name, email: res.data.email }
})

async function updateProfile() {
  await api.put('/profile', profile.value)
  profileMsg.value = 'Profile updated successfully!'
  setTimeout(() => profileMsg.value = '', 3000)
}

async function changePassword() {
  passMsg.value = ''
  passError.value = false
  try {
    await api.put('/profile/password', passwords.value)
    passMsg.value = 'Password changed successfully!'
    passwords.value = { current_password: '', password: '', password_confirmation: '' }
  } catch (e) {
    passError.value = true
    passMsg.value = e.response?.data?.message || 'Failed to change password.'
  }
}
</script>
