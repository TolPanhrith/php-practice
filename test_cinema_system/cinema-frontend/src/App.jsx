import { Routes, Route } from "react-router-dom";
import Navbar from "./components/Navbar";
import ProtectedRoute from "./components/ProtectedRoute";

import Home from "./pages/Home";
import Login from "./pages/auth/Login";
import Register from "./pages/auth/Register";

import MovieList from "./pages/customer/MovieList";
import MovieDetails from "./pages/customer/MovieDetails";
import BookNow from "./pages/customer/BookNow";
import SeatSelection from "./pages/customer/SeatSelection";
import Checkout from "./pages/customer/Checkout";
import TicketView from "./pages/customer/TicketView";
import MyBookings from "./pages/customer/MyBookings";
import Profile from "./pages/customer/Profile";

import AdminLayout from "./pages/admin/AdminLayout";
import StaffLayout from "./pages/staff/StaffLayout";

function App() {
  return (
    <div className="app-shell">
      <Navbar />
      <div className="app-body">
        <Routes>
          {/* Public */}
          <Route path="/" element={<Home />} />
          <Route path="/login" element={<Login />} />
          <Route path="/register" element={<Register />} />
          <Route path="/movies" element={<MovieList />} />
          <Route path="/movies/:id" element={<MovieDetails />} />

          {/* Customer only */}
          <Route
            path="/book/:movieId"
            element={
              <ProtectedRoute roles={["CUSTOMER"]}>
                <BookNow />
              </ProtectedRoute>
            }
          />
          <Route
            path="/book/:movieId/seats/:showtimeId"
            element={
              <ProtectedRoute roles={["CUSTOMER"]}>
                <SeatSelection />
              </ProtectedRoute>
            }
          />
          <Route
            path="/checkout"
            element={
              <ProtectedRoute roles={["CUSTOMER"]}>
                <Checkout />
              </ProtectedRoute>
            }
          />
          <Route
            path="/ticket/:id"
            element={
              <ProtectedRoute roles={["CUSTOMER"]}>
                <TicketView />
              </ProtectedRoute>
            }
          />
          <Route
            path="/my-bookings"
            element={
              <ProtectedRoute roles={["CUSTOMER"]}>
                <MyBookings />
              </ProtectedRoute>
            }
          />
          <Route
            path="/profile"
            element={
              <ProtectedRoute roles={["CUSTOMER"]}>
                <Profile />
              </ProtectedRoute>
            }
          />

          {/* Admin */}
          <Route
            path="/admin/*"
            element={
              <ProtectedRoute roles={["ADMIN"]}>
                <AdminLayout />
              </ProtectedRoute>
            }
          />

          {/* Staff */}
          <Route
            path="/staff/*"
            element={
              <ProtectedRoute roles={["STAFF"]}>
                <StaffLayout />
              </ProtectedRoute>
            }
          />

          {/* Fallback */}
          <Route path="*" element={<Home />} />
        </Routes>
      </div>
    </div>
  );
}

export default App;
