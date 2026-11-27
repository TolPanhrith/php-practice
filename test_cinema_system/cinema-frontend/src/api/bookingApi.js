import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("bookings");

const bookingApi = {
  ...base,
  getMyBookings: () => axiosClient.get("/bookings/my"),
  cancel: (id) => axiosClient.put(`/bookings/${id}/cancel`),
  checkout: (data) => axiosClient.post("/bookings/checkout", data),
  searchByTicketCode: (code) => axiosClient.get(`/bookings/ticket/${code}`),
  validateTicket: (code) => axiosClient.put(`/bookings/ticket/${code}/validate`),
  checkIn: (code) => axiosClient.put(`/bookings/ticket/${code}/checkin`),
};

export default bookingApi;
