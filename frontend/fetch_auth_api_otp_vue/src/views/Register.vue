<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'

const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')

const error = ref('')
const success = ref('')
const loading = ref(false)

const router = useRouter()

const register = async () => {
    error.value = ''
    success.value = ''
    loading.value = true

    try {
        await api.post('/register', {
            name: name.value,
            email: email.value,
            password: password.value,
            password_confirmation:
                passwordConfirmation.value,
        })

        success.value =
            'Registration successful. Please login.'

        setTimeout(() => {
            router.push('/login')
        }, 1000)

    } catch (err: any) {
        error.value =
            err.response?.data?.message ||
            'Registration failed.'

    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="register-page">

        <h1>Register</h1>

        <form @submit.prevent="register">

            <input v-model="name" type="text" placeholder="Name" required />

            <input v-model="email" type="email" placeholder="Email" required />

            <input v-model="password" type="password" placeholder="Password" required />

            <input v-model="passwordConfirmation" type="password" placeholder="Confirm Password" required />

            <button type="submit" :disabled="loading">
                {{ loading ? 'Registering...' : 'Register' }}
            </button>

        </form>

        <p v-if="error" class="error">
            {{ error }}
        </p>

        <p v-if="success" class="success">
            {{ success }}
        </p>

        <RouterLink to="/login">
            Already have an account? Login
        </RouterLink>

    </div>
</template>

<style scoped>
.register-page {
    width: 400px;
    margin: 100px auto;
}

input {
    display: block;
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

button {
    width: 100%;
    padding: 10px;
}

.error {
    color: red;
}

.success {
    color: green;
}
</style>