import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";

import authService from "../../services/authService";
import InputField from "../../components/auth/InputField";
import AuthCard from "../../components/auth/AuthCard";

const LoginPage = () => {
    const navigate = useNavigate();
    const [form, setForm] = useState({
        email: "",
        password: "",
    });
    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    const handleChange = (e) => {
        setForm({
            ...form,
            [e.target.name]: e.target.value,
        });
    };

    const handleSubmit = async (e) => {
      e.preventDefault();
      setError("");
      setLoading(true);

      try {
        console.log("Sending login:", form);

        const response = await authService.post("/login", form);

        console.log("Login response:", response.data);

        const { token, user } = response.data.data;

        localStorage.setItem("token", token);
        localStorage.setItem("user", JSON.stringify(user));

        if (user.role === "admin") {
          navigate("/admin");
        } else if (user.role === "staff") {
          navigate("/staff");
        } else if (user.role === "user") {
          navigate("/user");
        } else {
          setError("Unknown user role.");
        }
      } catch (error) {
        console.log("Login error:", error.response?.data);

        setError(error.response?.data?.message || "Login failed.");
      } finally {
        setLoading(false);
      }
    };
    return (
        <div className="flex min-h-screen items-center justify-center bg-gray-100 px-4">
            <AuthCard title="Welcome Back" description="Login to your account">
                {error && (
                    <div className="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">
                        {error}
                    </div>
                )}
                <form onSubmit={handleSubmit} className="space-y-5">
                    <InputField
                        label="Email"
                        type="email"
                        name="email"
                        value={form.email}
                        onChange={handleChange}
                        placeholder="you@example.com"
                    />
                    <InputField
                        label="Password"
                        type="password"
                        name="password"
                        value={form.password}
                        onChange={handleChange}
                        placeholder="••••••••"
                    />
                    <button type="submit" disabled={loading}
                        className="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {loading? "Signing in..." : "Sign In"}
                    </button>
                </form>
                <p className="mt-6 text-center text-sm text-gray-500">
                    Don't have an account?{" "}
                    <Link
                        to="/register"
                        className="font-semibold text-indigo-600 hover:text-indigo-700"
                    >
                        Create account
                    </Link>
                </p>
                <Link
                    to="/forgot-password"
                    className="text-sm text-center block mt-3 hover:underline font-medium text-indigo-600 hover:text-indigo-700"
                >
                    Forgot password?
                </Link>
            </AuthCard>
        </div>
    );
};

export default LoginPage;