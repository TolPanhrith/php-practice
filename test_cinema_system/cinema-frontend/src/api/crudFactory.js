import axiosClient from "./axiosClient";

// Generic CRUD factory so every resource module stays consistent
// and matches typical REST controller endpoints (e.g. Spring Boot / Express).
const createCrudApi = (resourcePath) => ({
  getAll: (params) => axiosClient.get(`/${resourcePath}`, { params }),
  getById: (id) => axiosClient.get(`/${resourcePath}/${id}`),
  create: (data) => axiosClient.post(`/${resourcePath}`, data),
  update: (id, data) => axiosClient.put(`/${resourcePath}/${id}`, data),
  remove: (id) => axiosClient.delete(`/${resourcePath}/${id}`),
});

export default createCrudApi;
