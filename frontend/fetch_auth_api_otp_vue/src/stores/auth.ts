import { defineStore } from "pinia";
import api from "@/services/api";

export interface User {
  id: number;
  name: string;
  email: string;
  role: string;
}

export const useAuthStore = defineStore("auth", {
  state: () => {
    const token = localStorage.getItem("token");
    const userData = localStorage.getItem("user");

    let user: User | null = null;

    if (userData && userData !== "undefined") {
      try {
        user = JSON.parse(userData);
      } catch (error) {
        console.error("Invalid user data:", error);
        localStorage.removeItem("user");
      }
    }

    return {
      token,
      user,
    };
  },

  getters: {
    isAuthenticated: (state) => {
      return !!state.token;
    },

    isAdmin: (state) => {
      return state.user?.role === "admin";
    },
  },

  actions: {
    async login(email: string, password: string) {
      const response = await api.post("/login", {
        email: email,
        password: password,
      });

      console.log("Laravel login response:", response.data);

      // IMPORTANT
      const data = response.data.data;

      console.log("Login data:", data);

      this.token = data.token;
      this.user = data.user;

      localStorage.setItem("token", data.token);

      localStorage.setItem("user", JSON.stringify(data.user));

      console.log("Token:", this.token);
      console.log("User:", this.user);
    },

    async logout() {
      try {
        await api.post("/logout");
      } catch (error) {
        console.error("Logout error:", error);
      }

      this.token = null;
      this.user = null;

      localStorage.removeItem("token");
      localStorage.removeItem("user");
    },
  },
});
