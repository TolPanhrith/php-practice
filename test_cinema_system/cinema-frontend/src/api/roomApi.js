import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("rooms");

const roomApi = {
  ...base,
  getByCinema: (cinemaId) => axiosClient.get(`/cinemas/${cinemaId}/rooms`),
};

export default roomApi;
