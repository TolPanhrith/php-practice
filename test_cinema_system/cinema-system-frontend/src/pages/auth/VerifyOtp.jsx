import { useState } from "react";
import { useNavigate } from "react-router-dom";
import { verifyOtp } from "../../services/authService";

const VerifyOtp = () => {

    const [otp, setOtp] = useState("");
    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    const navigate = useNavigate();

    const email =
        sessionStorage.getItem("otp_email");

    const handleSubmit = async (e) => {

        e.preventDefault();

        setLoading(true);
        setError("");

        try {

            const response =
                await verifyOtp(email, otp);

            const resetToken =
                response.data.data.reset_token;

            sessionStorage.setItem(
                "password_reset_token",
                resetToken
            );

            sessionStorage.removeItem("otp_email");

            navigate("/reset-password");

        } catch (error) {

            setError(
                error.response?.data?.message ||
                "Invalid OTP."
            );

        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-slate-50 flex items-center justify-center px-4">

            <div className="w-full max-w-md bg-white border rounded-2xl shadow-sm p-8">

                <h1 className="text-2xl font-bold">
                    Verify OTP
                </h1>

                <p className="mt-2 text-sm text-slate-500">
                    Enter the 6-digit code sent to
                </p>

                <p className="mt-1 font-medium">
                    {email}
                </p>

                {error && (
                    <div className="mt-5 p-3 bg-red-50 text-red-600 rounded-lg text-sm">
                        {error}
                    </div>
                )}

                <form
                    onSubmit={handleSubmit}
                    className="mt-6"
                >

                    <input
                        type="text"
                        inputMode="numeric"
                        maxLength={6}
                        value={otp}
                        onChange={(e) =>
                            setOtp(
                                e.target.value.replace(
                                    /\D/g,
                                    ""
                                )
                            )
                        }
                        placeholder="123456"
                        className="w-full border rounded-lg px-4 py-4 text-center text-2xl tracking-[0.5em]"
                        required
                    />

                    <button
                        type="submit"
                        disabled={
                            loading ||
                            otp.length !== 6
                        }
                        className="w-full mt-5 bg-indigo-600 text-white py-3 rounded-lg font-semibold disabled:opacity-50"
                    >
                        {loading
                            ? "Verifying..."
                            : "Verify OTP"}
                    </button>

                </form>

            </div>

        </div>
    );
};

export default VerifyOtp;