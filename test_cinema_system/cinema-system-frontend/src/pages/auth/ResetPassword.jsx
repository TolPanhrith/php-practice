import { useState } from "react";
import { useNavigate } from "react-router-dom";
import { resetPassword } from "../../services/authService";

const ResetPassword = () => {

    const [password, setPassword] = useState("");
    const [passwordConfirmation, setPasswordConfirmation] = useState("");

    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    const navigate = useNavigate();

    const resetToken =
        sessionStorage.getItem(
            "password_reset_token"
        );

    const handleSubmit = async (e) => {

        e.preventDefault();

        if (password !== passwordConfirmation) {
            setError("Passwords do not match.");
            return;
        }

        if (!resetToken) {
            setError("Reset session has expired.");
            return;
        }

        setLoading(true);
        setError("");

        try {

            await resetPassword(
                resetToken,
                password,
                passwordConfirmation
            );

            sessionStorage.removeItem(
                "password_reset_token"
            );

            navigate("/");

        } catch (error) {

            setError(
                error.response?.data?.message ||
                "Unable to reset password."
            );

        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="min-h-screen bg-slate-50 flex items-center justify-center px-4">

            <div className="w-full max-w-md bg-white border rounded-2xl shadow-sm p-8">

                <h1 className="text-2xl font-bold">
                    Create New Password
                </h1>

                <p className="mt-2 text-sm text-slate-500">
                    Enter your new password.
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

                    <label className="block text-sm font-medium mb-2">
                        New password
                    </label>

                    <input
                        type="password"
                        value={password}
                        onChange={(e) =>
                            setPassword(e.target.value)
                        }
                        minLength={8}
                        className="w-full border rounded-lg px-4 py-3"
                        required
                    />

                    <label className="block text-sm font-medium mb-2 mt-4">
                        Confirm password
                    </label>

                    <input
                        type="password"
                        value={passwordConfirmation}
                        onChange={(e) =>
                            setPasswordConfirmation(
                                e.target.value
                            )
                        }
                        className="w-full border rounded-lg px-4 py-3"
                        required
                    />

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full mt-6 bg-indigo-600 text-white py-3 rounded-lg font-semibold disabled:opacity-50"
                    >
                        {loading
                            ? "Resetting..."
                            : "Reset Password"}
                    </button>

                </form>

            </div>

        </div>
    );
};

export default ResetPassword;