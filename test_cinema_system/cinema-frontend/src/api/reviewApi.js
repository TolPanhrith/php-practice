import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("reviews");

const reviewApi = {
  ...base,
  getByMovie: (movieId) => axiosClient.get(`/movies/${movieId}/reviews`),
  getMyReviews: () => axiosClient.get("/reviews/my"),
};

export default reviewApi;
