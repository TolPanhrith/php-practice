import { useEffect, useState } from "react";
import bookingApi from "../../api/bookingApi";
import DataTable from "../../components/DataTable";
import Alert from "../../components/Alert";

export default function StaffBookings() {
  const [bookings, setBookings] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    bookingApi
      .getAll()
      .then((res) => setBookings(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load bookings."))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="admin-section">
      <h2>All Bookings</h2>
      <Alert type="error" message={error} />
      {loading ? (
        <p>Loading...</p>
      ) : (
        <DataTable
          columns={[
            { key: "id", label: "ID" },
            { key: "ticketCode", label: "Ticket Code" },
            { key: "customerName", label: "Customer", render: (r) => r.customer?.name || r.customerName },
            { key: "movieTitle", label: "Movie" },
            { key: "showTime", label: "Showtime", render: (r) => `${r.showDate || r.date} ${r.showTime || r.time}` },
            { key: "seats", label: "Seats", render: (r) => (r.seats || []).map((s) => s.seatCode || s.number).join(", ") },
            { key: "status", label: "Status", render: (r) => <span className={`badge badge-${(r.status || "").toLowerCase()}`}>{r.status}</span> },
          ]}
          rows={bookings}
          actions={false}
        />
      )}
    </div>
  );
}
