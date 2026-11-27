import { useEffect, useState } from "react";
import AdminLayout from "../../components/admin/AdminLayout";
import { getAllBookings } from "../../services/bookingService";

const ManageBookingsPage = () => {
  const [bookings, setBookings] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let active = true;
    setLoading(true);
    getAllBookings()
      .then((res) => {
        if (!active) return;
        const data = res.data?.data || res.data || [];
        setBookings(Array.isArray(data) ? data : []);
      })
      .catch((err) => {
        if (!active) return;
        setError(err.response?.data?.message || "Couldn't load bookings.");
      })
      .finally(() => active && setLoading(false));
    return () => {
      active = false;
    };
  }, []);

  return (
    <AdminLayout title="Bookings">
      {error && (
        <div className="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>
      )}

      <div className="overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-slate-100">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
              <th className="px-5 py-3">Code</th>
              <th className="px-5 py-3">Customer</th>
              <th className="px-5 py-3">Movie</th>
              <th className="px-5 py-3">Seats</th>
              <th className="px-5 py-3">Total</th>
              <th className="px-5 py-3">Status</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {loading ? (
              <tr>
                <td colSpan={6} className="px-5 py-8 text-center text-slate-400">
                  Loading...
                </td>
              </tr>
            ) : bookings.length === 0 ? (
              <tr>
                <td colSpan={6} className="px-5 py-8 text-center text-slate-400">
                  No bookings yet.
                </td>
              </tr>
            ) : (
              bookings.map((b) => (
                <tr key={b.id} className="hover:bg-slate-50">
                  <td className="px-5 py-3 font-semibold text-slate-900">{b.code || b.id}</td>
                  <td className="px-5 py-3 text-slate-500">{b.user?.name || b.user?.email || "—"}</td>
                  <td className="px-5 py-3 text-slate-500">
                    {b.showtime?.movie?.title || b.movie_title || "—"}
                  </td>
                  <td className="px-5 py-3 text-slate-500">
                    {(b.seats || []).map((s) => `${s.row}${s.number}`).join(", ") || "—"}
                  </td>
                  <td className="px-5 py-3 text-slate-500">
                    {b.total ? `$${Number(b.total).toFixed(2)}` : "—"}
                  </td>
                  <td className="px-5 py-3">
                    <span
                      className={`inline-block rounded-md px-2 py-1 text-xs font-semibold ${
                        b.status === "cancelled"
                          ? "bg-red-50 text-red-500"
                          : b.status === "checked_in"
                          ? "bg-green-50 text-green-600"
                          : "bg-indigo-50 text-indigo-600"
                      }`}
                    >
                      {b.status || "confirmed"}
                    </span>
                  </td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>
    </AdminLayout>
  );
};

export default ManageBookingsPage;
