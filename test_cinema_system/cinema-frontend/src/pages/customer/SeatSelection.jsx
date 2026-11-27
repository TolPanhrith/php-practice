import { useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import seatApi from "../../api/seatApi";
import showtimeApi from "../../api/showtimeApi";
import Alert from "../../components/Alert";

export default function SeatSelection() {
  const { movieId, showtimeId } = useParams();
  const navigate = useNavigate();

  const [showtime, setShowtime] = useState(null);
  const [seats, setSeats] = useState([]);
  const [selected, setSelected] = useState([]);
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    showtimeApi
      .getById(showtimeId)
      .then((res) => setShowtime(res.data.data || res.data))
      .catch(() => {});

    seatApi
      .getAvailability(showtimeId)
      .then((res) => setSeats(res.data.data || res.data || []))
      .catch((err) =>
        setError(err.response?.data?.message || "Failed to load seats.")
      )
      .finally(() => setLoading(false));
  }, [showtimeId]);

  const toggleSeat = (seat) => {
    if (seat.status === "BOOKED" || seat.status === "TAKEN") return;
    setSelected((prev) =>
      prev.find((s) => s.id === seat.id)
        ? prev.filter((s) => s.id !== seat.id)
        : [...prev, seat]
    );
  };

  // Group seats by row for a nicer grid, e.g. seat.row = "A"
  const rows = seats.reduce((acc, s) => {
    const row = s.row || s.rowLabel || s.seatCode?.[0] || "-";
    acc[row] = acc[row] || [];
    acc[row].push(s);
    return acc;
  }, {});

  const total = selected.reduce((sum, s) => sum + (s.price || 0), 0);

  const handleContinue = () => {
    if (selected.length === 0) return;
    navigate(`/checkout`, {
      state: {
        movieId,
        showtimeId,
        showtime,
        seats: selected,
        total,
      },
    });
  };

  return (
    <div className="page-container">
      <h1>Select Seats</h1>
      {showtime && (
        <p className="movie-meta">
          {showtime.movieTitle} · {showtime.startTime || showtime.time} ·{" "}
          {showtime.cinemaName} — {showtime.roomName}
        </p>
      )}

      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading seats...</p>
      ) : (
        <>
          <div className="screen-label">SCREEN</div>
          <div className="seat-map">
            {Object.keys(rows)
              .sort()
              .map((row) => (
                <div key={row} className="seat-row">
                  <span className="row-label">{row}</span>
                  {rows[row].map((seat) => {
                    const isTaken = seat.status === "BOOKED" || seat.status === "TAKEN";
                    const isSelected = selected.find((s) => s.id === seat.id);
                    return (
                      <button
                        key={seat.id}
                        className={`seat ${isTaken ? "seat-taken" : ""} ${
                          isSelected ? "seat-selected" : ""
                        }`}
                        disabled={isTaken}
                        onClick={() => toggleSeat(seat)}
                        title={seat.seatCode || `${row}${seat.number}`}
                      >
                        {seat.number || seat.seatCode?.slice(1)}
                      </button>
                    );
                  })}
                </div>
              ))}
          </div>

          <div className="seat-legend">
            <span><i className="seat" /> Available</span>
            <span><i className="seat seat-selected" /> Selected</span>
            <span><i className="seat seat-taken" /> Taken</span>
          </div>

          <div className="booking-summary-bar">
            <div>
              Selected: {selected.map((s) => s.seatCode || s.number).join(", ") || "None"}
            </div>
            <div>Total: ${total.toFixed(2)}</div>
            <button
              className="btn btn-primary"
              disabled={selected.length === 0}
              onClick={handleContinue}
            >
              Continue to Checkout
            </button>
          </div>
        </>
      )}
    </div>
  );
}
