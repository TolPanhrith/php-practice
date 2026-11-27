import { Routes, Route } from "react-router-dom";
import Sidebar from "../../components/Sidebar";
import UserManagement from "./UserManagement";
import MovieManagement from "./MovieManagement";
import CategoryManagement from "./CategoryManagement";
import CinemaManagement from "./CinemaManagement";
import RoomManagement from "./RoomManagement";
import SeatManagement from "./SeatManagement";
import ShowtimeManagement from "./ShowtimeManagement";
import BookingManagement from "./BookingManagement";
import PaymentManagement from "./PaymentManagement";
import ReviewManagement from "./ReviewManagement";
import Dashboard from "./Dashboard";

const items = [
  { path: "", label: "Dashboard", icon: "📊" },
  { path: "users", label: "Users", icon: "👤" },
  { path: "movies", label: "Movies", icon: "🎬" },
  { path: "categories", label: "Categories", icon: "🏷️" },
  { path: "cinemas", label: "Cinemas", icon: "🏢" },
  { path: "rooms", label: "Rooms", icon: "🚪" },
  { path: "seats", label: "Seats", icon: "💺" },
  { path: "showtimes", label: "Showtimes", icon: "🕒" },
  { path: "bookings", label: "Bookings", icon: "🎟️" },
  { path: "payments", label: "Payments", icon: "💳" },
  { path: "reviews", label: "Reviews", icon: "⭐" },
];

export default function AdminLayout() {
  return (
    <div className="dashboard-layout">
      <Sidebar items={items} basePath="/admin" />
      <main className="dashboard-content">
        <Routes>
          <Route index element={<Dashboard />} />
          <Route path="users" element={<UserManagement />} />
          <Route path="movies" element={<MovieManagement />} />
          <Route path="categories" element={<CategoryManagement />} />
          <Route path="cinemas" element={<CinemaManagement />} />
          <Route path="rooms" element={<RoomManagement />} />
          <Route path="seats" element={<SeatManagement />} />
          <Route path="showtimes" element={<ShowtimeManagement />} />
          <Route path="bookings" element={<BookingManagement />} />
          <Route path="payments" element={<PaymentManagement />} />
          <Route path="reviews" element={<ReviewManagement />} />
        </Routes>
      </main>
    </div>
  );
}
