<script setup lang="ts">
import { ref } from "vue";
import { useRouter } from "vue-router";
import api from "@/services/api";

const router = useRouter();

// Get email saved by ForgotPassword.vue
const email = ref(
    sessionStorage.getItem("otp_email") || ""
);

const otp = ref("");

const loading = ref(false);
const message = ref("");
const error = ref("");

const verifyOTP = async () => {
    loading.value = true;
    message.value = "";
    error.value = "";

    try {
        const response = await api.post("/verify-otp", {
            email: email.value,
            otp: otp.value,
        });

        console.log(
            "Verify OTP response:",
            response.data
        );

        /*
         * IMPORTANT
         *
         * Laravel returns:
         *
         * data: {
         *     reset_token: "..."
         * }
         */

        const resetToken =
            response.data.data.reset_token;

        console.log(
            "Reset token:",
            resetToken
        );

        // Save reset token for ResetPassword.vue
        sessionStorage.setItem(
            "password_reset_token",
            resetToken
        );

        // Keep email for ResetPassword.vue
        sessionStorage.setItem(
            "otp_email",
            email.value
        );

        // Go to reset password
        router.push("/reset-password");

    } catch (err: any) {

        console.error(
            "Verify OTP error:",
            err
        );

        error.value =
            err.response?.data?.message ||
            "Invalid or expired OTP.";

    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="verify-otp">

        <h1>Verify OTP</h1>

        <p>
            Enter the 6-digit OTP sent to:
        </p>

        <strong>
            {{ email }}
        </strong>

        <form @submit.prevent="verifyOTP">

            <div>
                <label>OTP</label>

                <input v-model="otp" type="text" inputmode="numeric" maxlength="6" placeholder="123456" required @input="
                    otp = otp.replace(/\D/g, '')
                    " />
            </div>

            <button type="submit" :disabled="loading || otp.length !== 6
                ">
                {{
                    loading
                        ? "Verifying..."
                        : "Verify OTP"
                }}
            </button>

        </form>

        <p v-if="message" class="success">
            {{ message }}
        </p>

        <p v-if="error" class="error">
            {{ error }}
        </p>

        <RouterLink to="/forgot-password">
            Change Email
        </RouterLink>

    </div>
</template>

<style scoped>
.verify-otp {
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
    text-align: center;
    font-size: 20px;
    letter-spacing: 5px;
}

button {
    width: 100%;
    padding: 10px;
    cursor: pointer;
}

button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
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