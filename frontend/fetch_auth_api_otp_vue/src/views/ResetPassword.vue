<script setup lang="ts">
import { ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import api from "@/services/api";

const route = useRoute();
const router = useRouter();

const token = route.query.token as string;
const email = route.query.email as string;

const password = ref("");
const passwordConfirmation = ref("");

const loading = ref(false);
const message = ref("");
const error = ref("");

const resetPassword = async () => {
  loading.value = true;
  message.value = "";
  error.value = "";

  try {

    const response = await api.post("/reset-password", {
      token: token,
      email: email,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    });

    console.log(
      "Reset password response:",
      response.data
    );

    message.value =
      response.data.message ||
      "Password reset successfully.";

    setTimeout(() => {
      router.push("/login");
    }, 1500);

  } catch (err: any) {

    console.error(
      "Reset password error:",
      err
    );

    error.value =
      err.response?.data?.message ||
      "Failed to reset password.";

  } finally {
    loading.value = false;
  }
};
</script>

<template>

  <div>

    <h1>Reset Password</h1>

    <p>
      Reset password for:
      <strong>{{ email }}</strong>
    </p>

    <form @submit.prevent="resetPassword">

      <input
        v-model="password"
        type="password"
        placeholder="New password"
        required
      />

      <input
        v-model="passwordConfirmation"
        type="password"
        placeholder="Confirm password"
        required
      />

      <button
        type="submit"
        :disabled="loading"
      >
        {{ loading ? "Resetting..." : "Reset Password" }}
      </button>

    </form>

    <p v-if="message">
      {{ message }}
    </p>

    <p v-if="error">
      {{ error }}
    </p>

  </div>

</template>