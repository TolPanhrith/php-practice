import { useEffect, useState } from "react";
import showtimeApi from "../../api/showtimeApi";
import seatApi from "../../api/seatApi";
import Alert from "../../components/Alert";

export default function StaffSeatAvailability() {
  const [showtimes, setShowtimes] = useState([]);
  const [selected, setSelected] = useState("");
  const [seats, setSeats] = useState([]);
  const [error, setError] = useState("");

  useEffect(() => {
    showtimeApi
      .getAll()
      .then((res) => setShowtimes(res.data.data || res.data || []))
      .catch(() => {});
  }, []);

  useEffect(() => {
    if (!selected) {
      setSeats([]);
      return;
    }
    setError("");
    seatApi
      .getAvailability(selected)
      .then((res) => setSeats(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load seats."));
  }, [selected]);

  const rows = seats.reduce((acc, s) => {
    const row = s.row || s.rowLabel || s.seatCode?.[0] || "-";
    acc[row] = acc[row] || [];
    acc[row].push(s);
    return acc;
  }, {});

  const available = seats.filter((s) => s.status !== "BOOKED" && s.status !== "TAKEN").length;

  return (
    <div className="admin-section">
      <h2>Seat Availability</h2>

      <select value={selected} onChange={(e) => setSelected(e.target.value)}>
        <option value="">-- Select a showtime --</option>
        {showtimes.map((st) => (
          <option key={st.id} value={st.id}>
            {(st.movie?.title || st.movieTitle)} · {st.date} {st.startTime || st.time} ·{" "}
            {st.room?.name || st.roomName}
          </option>
        ))}
      </select>

      <Alert type="error" message={error} />

      {selected && (
        <>
          <p>
            <b>{available}</b> / {seats.length} seats available
          </p>
          <div className="screen-label">SCREEN</div>
          <div className="seat-map">
            {Object.keys(rows)
              .sort()
              .map((row) => (
                <div key={row} className="seat-row">
                  <span className="row-label">{row}</span>
                  {rows[row].map((seat) => {
                    const isTaken = seat.status === "BOOKED" || seat.status === "TAKEN";
                    return (
                      <span
                        key={seat.id}
                        className={`seat ${isTaken ? "seat-taken" : ""}`}
                        title={seat.seatCode || `${row}${seat.number}`}
                      >
                        {seat.number || seat.seatCode?.slice(1)}
                      </span>
                    );
                  })}
                </div>
              ))}
          </div>
        </>
      )}
    </div>
  );
}
