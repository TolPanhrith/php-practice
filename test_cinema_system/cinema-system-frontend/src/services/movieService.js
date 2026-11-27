import API from "./authService";

export const getMovies = (params = {}) => {
  return API.get("/movies", { params });
};

export const getMovieById = (id) => {
  return API.get(`/movies/${id}`);
};

export const getShowtimesByMovie = (movieId) => {
  return API.get(`/movies/${movieId}/showtimes`);
};

export const createMovie = (payload) => {
  return API.post("/movies", payload);
};

export const updateMovie = (id, payload) => {
  return API.put(`/movies/${id}`, payload);
};

export const deleteMovie = (id) => {
  return API.delete(`/movies/${id}`);
};

export const getShowtimes = (params = {}) => {
  return API.get("/showtimes", { params });
};

export const createShowtime = (payload) => {
  return API.post("/showtimes", payload);
};

export const updateShowtime = (id, payload) => {
  return API.put(`/showtimes/${id}`, payload);
};

export const deleteShowtime = (id) => {
  return API.delete(`/showtimes/${id}`);
};
