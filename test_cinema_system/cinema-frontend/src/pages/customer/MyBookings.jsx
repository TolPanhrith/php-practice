import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import bookingApi from "../../api/bookingApi";
import Alert from "../../components/Alert";

export default function MyBookings() {
  const [bookings, setBookings] = useState([]);
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(true);

  const load = () => {
    setLoading(true);
    bookingApi
      .getMyBookings()
      .then((res) => setBookings(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load bookings."))
      .finally(() => setLoading(false));
  };

  useEffect(load, []);

  const handleCancel = async (id) => {
    if (!window.confirm("Cancel this booking?")) return;
    try {
      await bookingApi.cancel(id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Could not cancel booking.");
    }
  };

  return (
    <div className="page-container">
      <h1>My Bookings</h1>
      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading...</p>
      ) : (
        <div className="booking-list">
          {bookings.map((b) => (
            <div key={b.id} className="booking-row">
              <div>
                <h3>{b.movieTitle}</h3>
                <p className="movie-meta">
                  {b.cinemaName} · {b.showDate || b.date} {b.showTime || b.time}
                </p>
                <p>Seats: {(b.seats || []).map((s) => s.seatCode || s.number).join(", ")}</p>
                <span className={`badge badge-${(b.status || "").toLowerCase()}`}>{b.status}</span>
              </div>
              <div className="booking-row-actions">
                <Link className="btn btn-outline" to={`/ticket/${b.id}`}>
                  View Ticket
                </Link>
                {b.status !== "CANCELLED" && b.status !== "COMPLETED" && (
                  <button className="btn btn-danger" onClick={() => handleCancel(b.id)}>
                    Cancel
                  </button>
                )}
              </div>
            </div>
          ))}
          {bookings.length === 0 && <p className="empty-state">No bookings yet.</p>}
        </div>
      )}
    </div>
  );
}
