import axiosClient from "./axiosClient";
import createCrudApi from "./crudFactory";

const base = createCrudApi("payments");

const paymentApi = {
  ...base,
  pay: (data) => axiosClient.post("/payments", data),
  // data: { bookingId, method, ... }
};

export default paymentApi;
