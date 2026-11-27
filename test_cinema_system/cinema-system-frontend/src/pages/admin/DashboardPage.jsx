import { useEffect, useState } from "react";
import AdminLayout from "../../components/admin/AdminLayout";
import { getMovies, getShowtimes } from "../../services/movieService";
import { getAllBookings } from "../../services/bookingService";

const StatCard = ({ label, value, accent }) => (
  <div className="rounded-2xl bg-white p-6 shadow-md ring-1 ring-slate-100">
    <p className="text-sm text-slate-500">{label}</p>
    <p className={`mt-2 text-3xl font-bold ${accent || "text-slate-900"}`}>{value}</p>
  </div>
);

const DashboardPage = () => {
  const [stats, setStats] = useState({ movies: 0, showtimes: 0, bookings: 0, revenue: 0 });
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let active = true;
    setLoading(true);
    setError("");
    Promise.all([getMovies(), getShowtimes(), getAllBookings()])
      .then(([moviesRes, showtimesRes, bookingsRes]) => {
        if (!active) return;
        const movies = moviesRes.data?.data || moviesRes.data || [];
        const showtimes = showtimesRes.data?.data || showtimesRes.data || [];
        const bookings = bookingsRes.data?.data || bookingsRes.data || [];
        const revenue = (Array.isArray(bookings) ? bookings : []).reduce(
          (sum, b) => sum + (Number(b.total) || 0),
          0
        );
        setStats({
          movies: Array.isArray(movies) ? movies.length : 0,
          showtimes: Array.isArray(showtimes) ? showtimes.length : 0,
          bookings: Array.isArray(bookings) ? bookings.length : 0,
          revenue,
        });
      })
      .catch((err) => {
        if (!active) return;
        setError(
          err.response?.data?.message ||
            "Couldn't load dashboard stats right now."
        );
      })
      .finally(() => active && setLoading(false));
    return () => {
      active = false;
    };
  }, []);

  return (
    <AdminLayout title="Overview">
      {error && (
        <div className="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>
      )}
      <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <StatCard label="Total Movies" value={loading ? "—" : stats.movies} />
        <StatCard label="Showtimes" value={loading ? "—" : stats.showtimes} />
        <StatCard label="Bookings" value={loading ? "—" : stats.bookings} accent="text-indigo-600" />
        <StatCard
          label="Revenue"
          value={loading ? "—" : `$${stats.revenue.toFixed(2)}`}
          accent="text-green-600"
        />
      </div>

      <div className="mt-8 rounded-2xl bg-white p-6 shadow-md ring-1 ring-slate-100">
        <h2 className="font-bold text-slate-900">Quick actions</h2>
        <p className="mt-1 text-sm text-slate-500">
          Manage your catalog from the sidebar — add new movies, schedule showtimes, or review
          incoming bookings.
        </p>
      </div>
    </AdminLayout>
  );
};

export default DashboardPage;
