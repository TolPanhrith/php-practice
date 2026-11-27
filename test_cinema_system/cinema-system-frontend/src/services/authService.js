import axios from "axios";

const API = axios.create({
    baseURL: "http://127.0.0.1:8000/api",
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
    },
});

export const sendOtp = (email) => {
    return API.post("/password/otp/send", {
        email,
    });
};

export const verifyOtp = (email, otp) => {
    return API.post("/password/otp/verify", {
        email,
        otp,
    });
};

export const resetPassword = (
    resetToken,
    password,
    passwordConfirmation
) => {
    return API.post("/password/otp/reset", {
        reset_token: resetToken,
        password,
        password_confirmation: passwordConfirmation,
    });
};



export default API;