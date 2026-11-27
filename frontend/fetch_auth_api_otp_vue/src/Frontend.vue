<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

const logout = async () => {
  await auth.logout()
  router.push('/login')
}
</script>

<template>
  <div class="frontend">
    <h1>User Frontend</h1>

    <p>Welcome, {{ auth.user?.name }}</p>

    <p>Email: {{ auth.user?.email }}</p>

    <p>Role: {{ auth.user?.role }}</p>

    <button @click="logout">
      Logout
    </button>
  </div>
</template>