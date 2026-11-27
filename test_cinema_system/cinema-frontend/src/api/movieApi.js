import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("movies");

const movieApi = {
  ...base,
  search: (keyword) => axiosClient.get("/movies/search", { params: { keyword } }),
  filter: (params) => axiosClient.get("/movies/filter", { params }),
  uploadPoster: (id, file) => {
    const formData = new FormData();
    formData.append("poster", file);
    return axiosClient.post(`/movies/${id}/poster`, formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });
  },
};

export default movieApi;
