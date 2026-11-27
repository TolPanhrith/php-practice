import { Routes, Route, Navigate } from "react-router-dom";

import LoginPage from "./pages/auth/LoginPage";
import RegisterPage from "./pages/auth/RegisterPage";
import ForgotPassword from "./pages/auth/ForgotPassword";
import VerifyOtp from "./pages/auth/VerifyOtp";
import ResetPassword from "./pages/auth/ResetPassword";

import MoviesPage from "./pages/movies/MoviesPage";
import MovieDetailPage from "./pages/movies/MovieDetailPage";

import SeatSelectionPage from "./pages/booking/SeatSelectionPage";
import BookingSuccessPage from "./pages/booking/BookingSuccessPage";

import DashboardPage from "./pages/admin/DashboardPage";
import ManageMoviesPage from "./pages/admin/ManageMoviesPage";
import ManageShowtimesPage from "./pages/admin/ManageShowtimesPage";
import ManageBookingsPage from "./pages/admin/ManageBookingsPage";

import StaffPage from "./pages/staff/StaffPage";
import UserPage from "./pages/user/UserPage";

import ProtectedRoute from "./components/auth/ProtectedRoute";

const App = () => {
  return (
    <Routes>
      {/* Public browsing */}
      <Route path="/" element={<MoviesPage />} />
      <Route path="/movies/:id" element={<MovieDetailPage />} />

      {/* Authentication */}
      <Route path="/login" element={<LoginPage />} />
      <Route path="/register" element={<RegisterPage />} />
      <Route path="/forgot-password" element={<ForgotPassword />} />
      <Route path="/verify-otp" element={<VerifyOtp />} />
      <Route path="/reset-password" element={<ResetPassword />} />

      {/* Booking (any signed-in guest) */}
      <Route
        path="/booking/:showtimeId"
        element={
          <ProtectedRoute allowedRoles={["user", "admin", "staff"]}>
            <SeatSelectionPage />
          </ProtectedRoute>
        }
      />
      <Route
        path="/booking/success"
        element={
          <ProtectedRoute allowedRoles={["user", "admin", "staff"]}>
            <BookingSuccessPage />
          </ProtectedRoute>
        }
      />

      {/* Admin */}
      <Route
        path="/admin"
        element={
          <ProtectedRoute allowedRoles={["admin"]}>
            <DashboardPage />
          </ProtectedRoute>
        }
      />
      <Route
        path="/admin/movies"
        element={
          <ProtectedRoute allowedRoles={["admin"]}>
            <ManageMoviesPage />
          </ProtectedRoute>
        }
      />
      <Route
        path="/admin/showtimes"
        element={
          <ProtectedRoute allowedRoles={["admin"]}>
            <ManageShowtimesPage />
          </ProtectedRoute>
        }
      />
      <Route
        path="/admin/bookings"
        element={
          <ProtectedRoute allowedRoles={["admin"]}>
            <ManageBookingsPage />
          </ProtectedRoute>
        }
      />

      {/* Staff */}
      <Route
        path="/staff"
        element={
          <ProtectedRoute allowedRoles={["staff"]}>
            <StaffPage />
          </ProtectedRoute>
        }
      />

      {/* User */}
      <Route
        path="/user"
        element={
          <ProtectedRoute allowedRoles={["user"]}>
            <UserPage />
          </ProtectedRoute>
        }
      />

      {/* Unknown URL */}
      <Route path="*" element={<Navigate to="/" replace />} />
    </Routes>
  );
};

export default App;
