import axiosClient from "./axiosClient";

// Adjust endpoint paths here if your backend uses different routes
const authApi = {
  login: (data) => axiosClient.post("/auth/login", data),
  register: (data) => axiosClient.post("/auth/register", data),
  logout: () => axiosClient.post("/auth/logout"),
  getProfile: () => axiosClient.get("/auth/me"),
  updateProfile: (data) => axiosClient.put("/users/profile", data),
  changePassword: (data) => axiosClient.put("/users/change-password", data),
};

export default authApi;
