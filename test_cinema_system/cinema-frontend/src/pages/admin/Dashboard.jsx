import { useEffect, useState } from "react";
import movieApi from "../../api/movieApi";
import bookingApi from "../../api/bookingApi";
import userApi from "../../api/userApi";
import cinemaApi from "../../api/cinemaApi";

export default function Dashboard() {
  const [stats, setStats] = useState({
    movies: "-",
    bookings: "-",
    users: "-",
    cinemas: "-",
  });

  useEffect(() => {
    Promise.allSettled([
      movieApi.getAll(),
      bookingApi.getAll(),
      userApi.getAll(),
      cinemaApi.getAll(),
    ]).then(([movies, bookings, users, cinemas]) => {
      const count = (r) =>
        r.status === "fulfilled" ? (r.value.data.data || r.value.data || []).length : "-";
      setStats({
        movies: count(movies),
        bookings: count(bookings),
        users: count(users),
        cinemas: count(cinemas),
      });
    });
  }, []);

  return (
    <div className="admin-section">
      <h2>Dashboard</h2>
      <div className="stat-grid">
        <div className="stat-card">
          <span className="stat-value">{stats.movies}</span>
          <span className="stat-label">Movies</span>
        </div>
        <div className="stat-card">
          <span className="stat-value">{stats.bookings}</span>
          <span className="stat-label">Bookings</span>
        </div>
        <div className="stat-card">
          <span className="stat-value">{stats.users}</span>
          <span className="stat-label">Users</span>
        </div>
        <div className="stat-card">
          <span className="stat-value">{stats.cinemas}</span>
          <span className="stat-label">Cinemas</span>
        </div>
      </div>
    </div>
  );
}
