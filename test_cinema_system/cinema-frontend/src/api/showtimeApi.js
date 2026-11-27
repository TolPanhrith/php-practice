import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("showtimes");

const showtimeApi = {
  ...base,
  search: (params) => axiosClient.get("/showtimes/search", { params }),
  // params: { movieId, cinemaId, date }
  getByMovieCinemaDate: (params) => axiosClient.get("/showtimes/filter", { params }),
};

export default showtimeApi;
