import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { sendOtp } from "../../services/authService";

const ForgotPassword = () => {

    const [email, setEmail] = useState("");
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");

    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();

        setLoading(true);
        setError("");

        try {
            await sendOtp(email);

            sessionStorage.setItem(
                "otp_email",
                email
            );

            navigate("/verify-otp");

        } catch (error) {

            setError(
                error.response?.data?.message ||
                "Unable to send OTP."
            );

        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-slate-50 flex items-center justify-center px-4">

            <div className="w-full max-w-md bg-white border rounded-2xl shadow-sm p-8">

                <h1 className="text-2xl font-bold text-slate-900">
                    Forgot Password?
                </h1>

                <p className="mt-2 text-sm text-slate-500">
                    Enter your email and we'll send you a
                    verification code.
                </p>

                {error && (
                    <div className="mt-5 p-3 rounded-lg bg-red-50 text-red-600 text-sm">
                        {error}
                    </div>
                )}

                <form
                    onSubmit={handleSubmit}
                    className="mt-6"
                >

                    <label className="block text-sm font-medium text-slate-700 mb-2">
                        Email address
                    </label>

                    <input
                        type="email"
                        value={email}
                        onChange={(e) =>
                            setEmail(e.target.value)
                        }
                        placeholder="john@gmail.com"
                        className="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500"
                        required
                    />

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full mt-5 rounded-lg bg-indigo-600 py-3 text-white font-semibold hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {loading
                            ? "Sending..."
                            : "Send OTP"}
                    </button>

                </form>

                <Link
                    to="/"
                    className="block mt-6 text-center text-sm text-indigo-600"
                >
                    ← Back to login
                </Link>

            </div>

        </div>
    );
};

export default ForgotPassword;