<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

const router = useRouter()
const auth = useAuthStore()

const login = async () => {
    error.value = ''
    loading.value = true

    try {
        await auth.login(
            email.value,
            password.value
        )

        if (auth.user?.role === 'admin') {
            router.push('/dashboard')
        } else {
            router.push('/Frontend')
        }

    } catch (err: any) {
        error.value =
            err.response?.data?.message ||
            'Email or password is incorrect.'
    } finally {
        loading.value = false
    }

}
</script>

<template>
    <div class="login-page">

        <h1>Login</h1>

        <form @submit.prevent="login">

            <input v-model="email" type="email" placeholder="Email" required />

            <input v-model="password" type="password" placeholder="Password" required />

            <button type="submit" :disabled="loading">
                {{ loading ? 'Logging in...' : 'Login' }}
            </button>

        </form>

        <p v-if="error" class="error">
            {{ error }}
        </p>

        <RouterLink to="/register">
            Create account
        </RouterLink>

        <br>

        <RouterLink to="/forgot-password">
            Forgot password?
        </RouterLink>

    </div>
</template>

<style scoped>
.login-page {
    width: 400px;
    margin: 100px auto;
}

input {
    display: block;
    width: 100%;
    margin-bottom: 15px;
    padding: 10px;
}

button {
    width: 100%;
    padding: 10px;
}

.error {
    color: red;
}
</style>