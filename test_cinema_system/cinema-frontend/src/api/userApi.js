import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("users");

const userApi = {
  ...base,
  changeRole: (id, role) => axiosClient.put(`/users/${id}/role`, { role }),
  toggleStatus: (id) => axiosClient.put(`/users/${id}/status`),
};

export default userApi;
