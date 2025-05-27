<template>
  <div class="min-h-screen flex items-center justify-center py-12 relative overflow-hidden">
    <img
      :src="qhBg"
      alt="Background"
      class="absolute inset-0 w-full h-full object-cover opacity-90 pointer-events-none z-0"
    />
    <div class="flex flex-col md:flex-row w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden relative z-10">
      <div class="md:w-1/2 bg-teal-600 flex flex-col items-center justify-center p-8 text-white">
        <img src="../../assets/icons/primary.png" alt="weeGIT Logo" class="w-24 h-24 mb-6 animate-bounce" />
        <div class="heading text-2xl md:text-3xl font-bold mb-2 text-center">Almost there!</div>
        <div class="text-lg mb-1 text-center">Create your account credentials</div>
        <img src="../../assets/icons/secondary.png" alt="weeGIT Text Logo" class="w-32 mb-2" />
        <div class="text-sm opacity-80 text-center">it.</div>
      </div>
      <div class="md:w-1/2 flex flex-col justify-center p-8">
        <div class="heading text-2xl md:text-3xl text-teal-700 font-bold mb-6 text-center">Sign Up</div>
        <form @submit.prevent="handleSignUp" class="space-y-5">
          <div>
            <label class="block text-teal-700 mb-1">Username</label>
            <input
              v-model="form.Username"
              type="text"
              class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
              :class="{'border-red-500': errors.Username}"
              placeholder="Choose a username"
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
                placeholder="Create a password"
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
          <div>
            <label class="block text-teal-700 mb-1">Confirm Password</label>
            <div class="relative">
              <input
                v-model="form.ConfirmPassword"
                :type="showConfirm ? 'text' : 'password'"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
                :class="{'border-red-500': errors.ConfirmPassword}"
                placeholder="Confirm your password"
              />
              <button type="button" @click="showConfirm = !showConfirm"
                class="absolute right-2 top-1/2 -translate-y-1/2 focus:outline-none transform">
                <img
                  :src="showConfirm ? eyeOpen : eyeClose"
                  alt="Toggle confirm password visibility"
                  class="w-4 h-4"
                />
              </button>
            </div>
            <transition name="fade">
              <p v-if="errors.ConfirmPassword" class="text-red-500 text-sm mt-1">{{ errors.ConfirmPassword }}</p>
            </transition>
          </div>
          <button
            type="submit"
            class="w-full py-2 mt-2 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
          >
            Sign Up
          </button>
        </form>
        <div class="text-center mt-4 text-sm">
          Already have an account?
          <router-link to="/login" class="text-teal-700 font-bold hover:underline">Login here</router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import eyeOpen from '../../assets/icons/eyeOpen.png'
import eyeClose from '../../assets/icons/eyeClose.png'
import qhBg from '../../assets/icons/qh.jpg'

const router = useRouter()
const form = ref({
  FirstName: '',
  LastName: '',
  Email: '',
  Username: '',
  Password: '',
  ConfirmPassword: ''
})
const errors = ref({})
const showPassword = ref(false)
const showConfirm = ref(false)

onMounted(() => {
  // Retrieve data from localStorage
  const stepOneData = JSON.parse(localStorage.getItem('signupStepOne') || '{}')
  form.value.FirstName = stepOneData.FirstName || ''
  form.value.LastName = stepOneData.LastName || ''
  form.value.Email = stepOneData.Email || ''
})

function handleSignUp() {
  errors.value = {}
  // Frontend validation
  if (!form.value.Username) errors.value.Username = 'Username is required'
  if (!form.value.Password) errors.value.Password = 'Password is required'
  else if (form.value.Password.length < 8) errors.value.Password = 'Password must be at least 8 characters long'
  if (!form.value.ConfirmPassword) errors.value.ConfirmPassword = 'Please confirm your password'
  else if (form.value.Password !== form.value.ConfirmPassword) errors.value.ConfirmPassword = 'Passwords do not match'

  if (Object.keys(errors.value).length === 0) {
    // Only send the fields needed by the backend
    const payload = {
      FirstName: form.value.FirstName,
      LastName: form.value.LastName,
      Email: form.value.Email,
      Username: form.value.Username,
      Password: form.value.Password,
      ConfirmPassword: form.value.ConfirmPassword
    }

    fetch('/signup/step2', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify(payload)
    })
      .then(res => res.json())
      .then(data => {
        if (data.errors) {
          errors.value = Object.fromEntries(
            Object.entries(data.errors).map(([k, v]) => [k, v[0]])
          )
        } else {
          // Registration successful, clear stored data and redirect
          localStorage.removeItem('signupStepOne')
          router.push({ name: 'Login' })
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