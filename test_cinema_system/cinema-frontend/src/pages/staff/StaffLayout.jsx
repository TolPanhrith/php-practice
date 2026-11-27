import { Routes, Route } from "react-router-dom";
import Sidebar from "../../components/Sidebar";
import StaffBookings from "./StaffBookings";
import TicketSearch from "./TicketSearch";
import StaffShowtimes from "./StaffShowtimes";
import StaffSeatAvailability from "./StaffSeatAvailability";

const items = [
  { path: "", label: "Bookings", icon: "🎟️" },
  { path: "tickets", label: "Search / Scan Ticket", icon: "🔍" },
  { path: "showtimes", label: "Showtimes", icon: "🕒" },
  { path: "seats", label: "Seat Availability", icon: "💺" },
];

export default function StaffLayout() {
  return (
    <div className="dashboard-layout">
      <Sidebar items={items} basePath="/staff" />
      <main className="dashboard-content">
        <Routes>
          <Route index element={<StaffBookings />} />
          <Route path="tickets" element={<TicketSearch />} />
          <Route path="showtimes" element={<StaffShowtimes />} />
          <Route path="seats" element={<StaffSeatAvailability />} />
        </Routes>
      </main>
    </div>
  );
}
