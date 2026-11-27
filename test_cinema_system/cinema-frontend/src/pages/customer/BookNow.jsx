import { useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import movieApi from "../../api/movieApi";
import cinemaApi from "../../api/cinemaApi";
import showtimeApi from "../../api/showtimeApi";
import Alert from "../../components/Alert";

export default function BookNow() {
  const { movieId } = useParams();
  const navigate = useNavigate();

  const [movie, setMovie] = useState(null);
  const [cinemas, setCinemas] = useState([]);
  const [selectedCinema, setSelectedCinema] = useState("");
  const [selectedDate, setSelectedDate] = useState(
    new Date().toISOString().slice(0, 10)
  );
  const [showtimes, setShowtimes] = useState([]);
  const [error, setError] = useState("");

  useEffect(() => {
    movieApi.getById(movieId).then((res) => setMovie(res.data.data || res.data));
    cinemaApi.getAll().then((res) => setCinemas(res.data.data || res.data || []));
  }, [movieId]);

  useEffect(() => {
    if (!selectedCinema || !selectedDate) {
      setShowtimes([]);
      return;
    }
    setError("");
    showtimeApi
      .getByMovieCinemaDate({
        movieId,
        cinemaId: selectedCinema,
        date: selectedDate,
      })
      .then((res) => setShowtimes(res.data.data || res.data || []))
      .catch((err) =>
        setError(err.response?.data?.message || "Failed to load showtimes.")
      );
  }, [selectedCinema, selectedDate, movieId]);

  return (
    <div className="page-container">
      <h1>Book Tickets{movie ? ` — ${movie.title}` : ""}</h1>

      <div className="booking-step">
        <h3>1. Select Cinema</h3>
        <select
          value={selectedCinema}
          onChange={(e) => setSelectedCinema(e.target.value)}
        >
          <option value="">-- Choose a cinema --</option>
          {cinemas.map((c) => (
            <option key={c.id} value={c.id}>
              {c.name} — {c.address || c.location}
            </option>
          ))}
        </select>
      </div>

      <div className="booking-step">
        <h3>2. Select Date</h3>
        <input
          type="date"
          value={selectedDate}
          min={new Date().toISOString().slice(0, 10)}
          onChange={(e) => setSelectedDate(e.target.value)}
        />
      </div>

      <div className="booking-step">
        <h3>3. Select Showtime</h3>
        <Alert type="error" message={error} />
        <div className="showtime-list">
          {showtimes.map((st) => (
            <button
              key={st.id}
              className="btn btn-outline showtime-btn"
              onClick={() => navigate(`/book/${movieId}/seats/${st.id}`)}
            >
              {st.startTime || st.time} · {st.roomName || st.room?.name}
            </button>
          ))}
          {selectedCinema && selectedDate && showtimes.length === 0 && !error && (
            <p className="empty-state">No showtimes for this selection.</p>
          )}
        </div>
      </div>
    </div>
  );
}
