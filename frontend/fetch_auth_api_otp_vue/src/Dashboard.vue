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
    <div class="dashboard">

        <!-- Admin Dashboard -->
        <div v-if="auth.user?.role === 'admin'">
            <h1>Admin Dashboard</h1>

            <p>Welcome Admin, {{ auth.user?.name }}</p>

            <p>Email: {{ auth.user?.email }}</p>

            <p>Role: {{ auth.user?.role }}</p>

            <hr>

            <h2>Admin Management</h2>

            <button>Manage Users</button>
            <button>Manage Products</button>
        </div>

        <!-- Normal User Dashboard -->
        <div v-else>
            <h1>User Dashboard</h1>

            <p>Welcome, {{ auth.user?.name }}</p>

            <p>Email: {{ auth.user?.email }}</p>

            <p>Role: {{ auth.user?.role }}</p>
        </div>

        <button @click="logout">
            Logout
        </button>

    </div>
</template>

<style scoped>
.dashboard {
    max-width: 800px;
    margin: 50px auto;
    padding: 30px;
}

button {
    margin: 10px;
    padding: 10px 20px;
    cursor: pointer;
}
</style>