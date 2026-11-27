import { useEffect, useState } from "react";
import MainLayout from "../../components/layout/MainLayout";
import BookingHistoryCard from "../../components/user/BookingHistoryCard";
import { getMyBookings } from "../../services/bookingService";

const getUser = () => {
  try {
    return JSON.parse(localStorage.getItem("user"));
  } catch {
    return null;
  }
};

const UserPage = () => {
  const user = getUser();
  const [bookings, setBookings] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let active = true;
    setLoading(true);
    setError("");
    getMyBookings()
      .then((res) => {
        if (!active) return;
        const data = res.data?.data || res.data || [];
        setBookings(Array.isArray(data) ? data : []);
      })
      .catch((err) => {
        if (!active) return;
        setError(
          err.response?.data?.message ||
            "Couldn't load your bookings right now. Please try again shortly."
        );
      })
      .finally(() => active && setLoading(false));
    return () => {
      active = false;
    };
  }, []);

  return (
    <MainLayout>
      <div className="rounded-2xl bg-white p-6 shadow-md ring-1 ring-slate-100">
        <div className="flex items-center gap-4">
          <div className="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-600 text-lg font-bold text-white">
            {(user?.name || user?.email || "U").charAt(0).toUpperCase()}
          </div>
          <div>
            <p className="font-bold text-slate-900">{user?.name || "Moviegoer"}</p>
            <p className="text-sm text-slate-500">{user?.email}</p>
          </div>
        </div>
      </div>

      <div className="mt-8">
        <h2 className="text-lg font-bold text-slate-900">My Bookings</h2>

        {error && (
          <div className="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>
        )}

        {loading ? (
          <div className="mt-4 space-y-3">
            {Array.from({ length: 3 }).map((_, i) => (
              <div key={i} className="h-20 animate-pulse rounded-xl bg-slate-100" />
            ))}
          </div>
        ) : bookings.length === 0 ? (
          <div className="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white py-12 text-center">
            <p className="text-3xl">🎟️</p>
            <p className="mt-2 font-semibold text-slate-700">No bookings yet</p>
            <p className="text-sm text-slate-500">Browse now showing movies to book your first ticket.</p>
          </div>
        ) : (
          <div className="mt-4 space-y-3">
            {bookings.map((b) => (
              <BookingHistoryCard key={b.id} booking={b} />
            ))}
          </div>
        )}
      </div>
    </MainLayout>
  );
};

export default UserPage;
