import API from "./authService";

export const getShowtimeSeats = (showtimeId) => {
  return API.get(`/showtimes/${showtimeId}/seats`);
};

export const createBooking = (payload) => {
  // payload: { showtime_id, seat_ids: [] }
  return API.post("/bookings", payload);
};

export const getMyBookings = () => {
  return API.get("/bookings/me");
};

export const getAllBookings = (params = {}) => {
  return API.get("/bookings", { params });
};

export const cancelBooking = (id) => {
  return API.delete(`/bookings/${id}`);
};

export const checkInBooking = (code) => {
  return API.post("/bookings/check-in", { code });
};
