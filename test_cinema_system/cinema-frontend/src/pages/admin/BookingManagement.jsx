import { useEffect, useState } from "react";
import bookingApi from "../../api/bookingApi";
import DataTable from "../../components/DataTable";
import Alert from "../../components/Alert";

export default function BookingManagement() {
  const [bookings, setBookings] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  const load = () => {
    setLoading(true);
    bookingApi
      .getAll()
      .then((res) => setBookings(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load bookings."))
      .finally(() => setLoading(false));
  };

  useEffect(load, []);

  const handleCancel = async (row) => {
    if (!window.confirm("Cancel this booking?")) return;
    try {
      await bookingApi.cancel(row.id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Could not cancel booking.");
    }
  };

  return (
    <div className="admin-section">
      <div className="admin-section-header">
        <h2>Bookings</h2>
      </div>

      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading...</p>
      ) : (
        <DataTable
          columns={[
            { key: "id", label: "ID" },
            { key: "customerName", label: "Customer", render: (r) => r.customer?.name || r.customerName },
            { key: "movieTitle", label: "Movie" },
            { key: "showDate", label: "Date", render: (r) => r.showDate || r.date },
            { key: "showTime", label: "Time", render: (r) => r.showTime || r.time },
            { key: "seats", label: "Seats", render: (r) => (r.seats || []).map((s) => s.seatCode || s.number).join(", ") },
            { key: "status", label: "Status", render: (r) => <span className={`badge badge-${(r.status || "").toLowerCase()}`}>{r.status}</span> },
          ]}
          rows={bookings}
          onDelete={handleCancel}
          onEdit={null}
        />
      )}
    </div>
  );
}
