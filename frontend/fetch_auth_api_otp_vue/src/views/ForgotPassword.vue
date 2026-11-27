<script setup lang="ts">
import { ref } from "vue";
import { useRouter } from "vue-router";
import api from "@/services/api";

const router = useRouter();

const email = ref("");
const loading = ref(false);
const message = ref("");
const error = ref("");

const forgotPassword = async () => {
    loading.value = true;
    message.value = "";
    error.value = "";

    try {
        const response = await api.post("/forgot-password", {
            email: email.value,
        });

        console.log("Forgot password response:", response.data);

        if (response.data.success) {
            // Save email for VerifyOTP.vue
            sessionStorage.setItem(
                "otp_email",
                email.value
            );

            // Go to OTP page
            router.push("/verify-otp");
        }
    } catch (err: any) {
        console.error("Forgot password error:", err);

        error.value =
            err.response?.data?.message ||
            "Failed to send OTP.";
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="forgot-password">

        <h1>Forgot Password</h1>

        <p>
            Enter your email to receive a 6-digit OTP.
        </p>

        <form @submit.prevent="forgotPassword">

            <div>
                <label>Email</label>

                <input v-model="email" type="email" placeholder="Enter your email" required />
            </div>

            <button type="submit" :disabled="loading">
                {{ loading ? "Sending..." : "Send OTP" }}
            </button>

        </form>

        <p v-if="message" class="success">
            {{ message }}
        </p>

        <p v-if="error" class="error">
            {{ error }}
        </p>

    </div>
</template>

<style scoped>
.forgot-password {
    width: 400px;
    margin: 80px auto;
    padding: 30px;
}

h1 {
    margin-bottom: 10px;
}

form {
    margin-top: 25px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 10px;
    cursor: pointer;
}

.success {
    color: green;
    margin-top: 15px;
}

.error {
    color: red;
    margin-top: 15px;
}
</style>