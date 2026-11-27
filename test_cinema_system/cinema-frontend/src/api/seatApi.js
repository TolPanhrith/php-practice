import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("seats");

const seatApi = {
  ...base,
  getByRoom: (roomId) => axiosClient.get(`/rooms/${roomId}/seats`),
  getAvailability: (showtimeId) =>
    axiosClient.get(`/showtimes/${showtimeId}/seats`),
};

export default seatApi;
