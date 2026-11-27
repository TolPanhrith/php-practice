import { createRouter, createWebHistory } from "vue-router";

import Login from "@/views/Login.vue";
import Register from "@/views/Register.vue";
import ForgotPassword from "@/views/ForgotPassword.vue";
import VerifyOTP from "@/views/VerifyOTP.vue";
import ResetPassword from "@/views/ResetPassword.vue";

import Dashboard from "@/Dashboard.vue";
import Frontend from "@/Frontend.vue";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),

  routes: [
    {
      path: "/",
      redirect: "/login",
    },

    {
      path: "/login",
      name: "login",
      component: Login,
    },

    {
      path: "/register",
      name: "register",
      component: Register,
    },

    {
      path: "/forgot-password",
      name: "forgot-password",
      component: ForgotPassword,
    },

    {
      path: "/verify-otp",
      name: "verify-otp",
      component: VerifyOTP,
    },

    {
      path: "/reset-password",
      name: "reset-password",
      component: ResetPassword,
    },

    {
      path: "/frontend",
      name: "frontend",
      component: Frontend,
      meta: {
        requiresAuth: true,
        role: "user",
      },
    },

    {
      path: "/dashboard",
      name: "dashboard",
      component: Dashboard,
      meta: {
        requiresAuth: true,
        role: "admin",
      },
    },
  ],
});

router.beforeEach((to) => {
  const token = localStorage.getItem("token");

  let user = null;

  try {
    const userData = localStorage.getItem("user");

    if (userData) {
      user = JSON.parse(userData);
    }
  } catch (error) {
    console.error("Invalid user data:", error);

    localStorage.removeItem("user");
  }

  if (to.meta.requiresAuth && !token) {
    return "/login";
  }

  if (to.meta.role && user?.role !== to.meta.role) {
    if (user?.role === "admin") {
      return "/dashboard";
    }

    return "/frontend";
  }
});

export default router;
