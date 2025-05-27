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
        <div class="heading text-2xl md:text-3xl font-bold mb-2 text-center">Lost something?</div>
        <div class="text-lg mb-1 text-center">I get it, You get it,</div>
        <img src="../../assets/icons/secondary.png" alt="weeGIT Text Logo" class="w-32 mb-2" />
        <div class="text-sm opacity-80 text-center">it.</div>
      </div>
      <div class="md:w-1/2 flex flex-col justify-center p-8">
        <div class="heading text-2xl md:text-3xl text-teal-700 font-bold mb-6 text-center">Sign Up</div>
        <form @submit.prevent="handleNext" class="space-y-5">
          <div>
            <label class="block text-teal-700 mb-1">First Name</label>
            <input
              v-model="form.FirstName"
              type="text"
              class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
              :class="{'border-red-500': errors.FirstName}"
              placeholder="Enter your first name"
            />
            <transition name="fade">
              <p v-if="errors.FirstName" class="text-red-500 text-sm mt-1">{{ errors.FirstName }}</p>
            </transition>
          </div>
          <div>
            <label class="block text-teal-700 mb-1">Last Name</label>
            <input
              v-model="form.LastName"
              type="text"
              class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
              :class="{'border-red-500': errors.LastName}"
              placeholder="Enter your last name"
            />
            <transition name="fade">
              <p v-if="errors.LastName" class="text-red-500 text-sm mt-1">{{ errors.LastName }}</p>
            </transition>
          </div>
          <div>
            <label class="block text-teal-700 mb-1">Email</label>
            <input
              v-model="form.Email"
              type="email"
              class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-teal-400 transition"
              :class="{'border-red-500': errors.Email}"
              placeholder="Enter your WVSU email"
            />
            <transition name="fade">
              <p v-if="errors.Email" class="text-red-500 text-sm mt-1">{{ errors.Email }}</p>
            </transition>
          </div>
          <button
            type="submit"
            class="w-full py-2 mt-2 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded transition duration-200 shadow-md"
          >
            Next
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
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import qhBg from '../../assets/icons/qh.jpg'

const router = useRouter()
const form = ref({
  FirstName: '',
  LastName: '',
  Email: ''
})
const errors = ref({})

function handleNext() {
  errors.value = {}
  // Frontend validation
  if (!form.value.FirstName) errors.value.FirstName = 'First name is required'
  if (!form.value.LastName) errors.value.LastName = 'Last name is required'
  if (!form.value.Email) {
    errors.value.Email = 'Email is required'
  } else if (
    !/^[\w-.]+@([\w-]+\.)+[\w-]{2,4}$/.test(form.value.Email) ||
    !form.value.Email.endsWith('@wvsu.edu.ph')
  ) {
    errors.value.Email = 'Invalid email address'
  }

  if (Object.keys(errors.value).length === 0) {
    fetch('/signup/step1', {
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
        } else {
          // Store data in localStorage and go to step two (no query params)
          localStorage.setItem('signupStepOne', JSON.stringify(form.value))
          router.push({ name: 'SignUpStepTwo' })
        }
      })
      .catch(() => {
        errors.value.general = 'An error occurred. Please try again.'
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