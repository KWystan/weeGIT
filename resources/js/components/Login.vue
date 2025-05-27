<template>
  <div class="min-h-screen flex items-center justify-center py-12 relative overflow-hidden">
    <!-- Background image with reduced opacity -->
    <img
      :src="qhBg"
      alt="Background"
      class="absolute inset-0 w-full h-full object-cover opacity-90 pointer-events-none z-0"
    />
    <!-- Main content above the background -->
    <div class="flex flex-col md:flex-row w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden relative z-10">
      <!-- Left Side (Logo & Text) -->
      <div class="md:w-1/2 bg-teal-600 flex flex-col items-center justify-center p-8 text-white">
        <img src="../../assets/icons/primary.png" alt="weeGIT Logo" class="w-24 h-24 mb-6 animate-bounce" />
        <div class="heading text-2xl md:text-3xl font-bold mb-2 text-center">Welcome back!</div>
        <div class="text-lg mb-1 text-center">Log in to your weeGIT account</div>
        <img src="../../assets/icons/secondary.png" alt="weeGIT Text Logo" class="w-32 mb-2" />
        <div class="text-sm opacity-80 text-center">it.</div>
      </div>
      <!-- Right Side (Form) -->
      <div class="md:w-1/2 flex flex-col justify-center p-8">
        <div class="heading text-2xl md:text-3xl text-teal-700 font-bold mb-6 text-center">Login</div>
        <form @submit.prevent="handleLogin" class="space-y-5">
          <div>
            <label class="block text-teal-700 mb-1">Username</label>
            <input
              v-model="form.Username"
              type="text"
              class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
              :class="{'border-red-500': errors.Username}"
              placeholder="Enter your username"
            />
            <transition name="fade">
              <p v-if="errors.Username" class="text-red-500 text-sm mt-1">{{ errors.Username }}</p>
            </transition>
          </div>
          <div>
            <label class="block text-teal-700 mb-1">Password</label>
            <div class="relative">
              <input
                v-model="form.Password"
                :type="showPassword ? 'text' : 'password'"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
                :class="{'border-red-500': errors.Password}"
                placeholder="Enter your password"
              />
              <button type="button" @click="showPassword = !showPassword"
                class="absolute right-2 top-1/2 -translate-y-1/2 focus:outline-none transform">
                <img
                  :src="showPassword ? eyeOpen : eyeClose"
                  alt="Toggle password visibility"
                  class="w-4 h-4"
                />
              </button>
            </div>
            <transition name="fade">
              <p v-if="errors.Password" class="text-red-500 text-sm mt-1">{{ errors.Password }}</p>
            </transition>
          </div>

          <!-- Forgot password link -->
          <div class="text-right mt-2">
            <router-link to="/forgot-password" class="text-teal-700 font-bold hover:underline text-sm">
              Forgot password?
            </router-link>
          </div>
          
          <button
            type="submit"
            class="w-full py-2 mt-2 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
          >
            Login
          </button>
        </form>
        <div class="text-center mt-4 text-sm">
          Don't have an account?
          <router-link to="/signup/step1" class="text-teal-700 font-bold hover:underline">Sign up here</router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import eyeOpen from '../../assets/icons/eyeOpen.png'
import eyeClose from '../../assets/icons/eyeClose.png'
import qhBg from '../../assets/icons/qh.jpg'

const router = useRouter()
const form = ref({
  Username: '',
  Password: ''
})
const errors = ref({})
const showPassword = ref(false)

function handleLogin() {
  errors.value = {}
  if (!form.value.Username) errors.value.Username = 'Username is required'
  if (!form.value.Password) errors.value.Password = 'Password is required'

  if (Object.keys(errors.value).length === 0) {
    fetch('/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify(form.value)
    })
      .then(res => res.json())
      .then(data => {
        if (data.errors) {
          errors.value = Object.fromEntries(
            Object.entries(data.errors).map(([k, v]) => [k, v[0]])
          )
        } else if (data.success) {
          if (data.UserType === 'admin') {
            router.push({ name: 'AdminDashboard' })
          } else {
            router.push({ name: 'UserDashboard' })
          }
        }
      })
      .catch(() => {
        errors.value.general = 'Server error. Please try again.'
      })
  }
}
</script>

<style scoped>
.heading {
  font-family: 'Freeman', sans-serif;
}
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>