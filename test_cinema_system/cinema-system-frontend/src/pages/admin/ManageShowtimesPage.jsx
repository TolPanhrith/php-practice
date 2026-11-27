import { useEffect, useState } from "react";
import AdminLayout from "../../components/admin/AdminLayout";
import InputField from "../../components/auth/InputField";
import {
  createShowtime,
  deleteShowtime,
  getMovies,
  getShowtimes,
  updateShowtime,
} from "../../services/movieService";

const emptyForm = { movie_id: "", date: "", time: "", hall_name: "", price: "" };

const ManageShowtimesPage = () => {
  const [showtimes, setShowtimes] = useState([]);
  const [movies, setMovies] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState(null);
  const [form, setForm] = useState(emptyForm);
  const [saving, setSaving] = useState(false);

  const load = () => {
    setLoading(true);
    setError("");
    Promise.all([getShowtimes(), getMovies()])
      .then(([showtimesRes, moviesRes]) => {
        const showtimeData = showtimesRes.data?.data || showtimesRes.data || [];
        const movieData = moviesRes.data?.data || moviesRes.data || [];
        setShowtimes(Array.isArray(showtimeData) ? showtimeData : []);
        setMovies(Array.isArray(movieData) ? movieData : []);
      })
      .catch((err) => {
        setError(err.response?.data?.message || "Couldn't load showtimes.");
      })
      .finally(() => setLoading(false));
  };

  useEffect(load, []);

  const movieTitle = (id) => movies.find((m) => String(m.id) === String(id))?.title || "—";

  const openCreate = () => {
    setEditingId(null);
    setForm(emptyForm);
    setShowForm(true);
  };

  const openEdit = (s) => {
    setEditingId(s.id);
    setForm({
      movie_id: s.movie_id || s.movie?.id || "",
      date: s.date || s.starts_at?.slice(0, 10) || "",
      time: s.time || s.starts_at?.slice(11, 16) || "",
      hall_name: s.hall_name || "",
      price: s.price || "",
    });
    setShowForm(true);
  };

  const handleChange = (e) => setForm({ ...form, [e.target.name]: e.target.value });

  const handleSubmit = async (e) => {
    e.preventDefault();
    setSaving(true);
    setError("");
    try {
      if (editingId) {
        await updateShowtime(editingId, form);
      } else {
        await createShowtime(form);
      }
      setShowForm(false);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Couldn't save this showtime.");
    } finally {
      setSaving(false);
    }
  };

  const handleDelete = async (id) => {
    if (!window.confirm("Remove this showtime?")) return;
    try {
      await deleteShowtime(id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Couldn't remove this showtime.");
    }
  };

  return (
    <AdminLayout title="Showtimes">
      <div className="mb-5 flex justify-end">
        <button
          onClick={openCreate}
          className="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-indigo-700"
        >
          + Add Showtime
        </button>
      </div>

      {error && (
        <div className="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>
      )}

      <div className="overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-slate-100">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
              <th className="px-5 py-3">Movie</th>
              <th className="px-5 py-3">Date</th>
              <th className="px-5 py-3">Time</th>
              <th className="px-5 py-3">Hall</th>
              <th className="px-5 py-3">Price</th>
              <th className="px-5 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {loading ? (
              <tr>
                <td colSpan={6} className="px-5 py-8 text-center text-slate-400">
                  Loading...
                </td>
              </tr>
            ) : showtimes.length === 0 ? (
              <tr>
                <td colSpan={6} className="px-5 py-8 text-center text-slate-400">
                  No showtimes scheduled yet.
                </td>
              </tr>
            ) : (
              showtimes.map((s) => (
                <tr key={s.id} className="hover:bg-slate-50">
                  <td className="px-5 py-3 font-semibold text-slate-900">
                    {s.movie?.title || movieTitle(s.movie_id)}
                  </td>
                  <td className="px-5 py-3 text-slate-500">{s.date || s.starts_at?.slice(0, 10)}</td>
                  <td className="px-5 py-3 text-slate-500">{s.time || s.starts_at?.slice(11, 16)}</td>
                  <td className="px-5 py-3 text-slate-500">{s.hall_name || "—"}</td>
                  <td className="px-5 py-3 text-slate-500">{s.price ? `$${s.price}` : "—"}</td>
                  <td className="px-5 py-3">
                    <div className="flex justify-end gap-2">
                      <button
                        onClick={() => openEdit(s)}
                        className="rounded-md px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50"
                      >
                        Edit
                      </button>
                      <button
                        onClick={() => handleDelete(s.id)}
                        className="rounded-md px-3 py-1.5 text-xs font-semibold text-red-500 hover:bg-red-50"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>

      {showForm && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
          <div className="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
            <h2 className="text-lg font-bold text-slate-900">
              {editingId ? "Edit Showtime" : "Add Showtime"}
            </h2>
            <form onSubmit={handleSubmit} className="mt-5 space-y-4">
              <div className="space-y-2">
                <label className="block text-sm font-medium text-gray-700">Movie</label>
                <select
                  name="movie_id"
                  value={form.movie_id}
                  onChange={handleChange}
                  className="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100"
                >
                  <option value="">Select a movie</option>
                  {movies.map((m) => (
                    <option key={m.id} value={m.id}>
                      {m.title}
                    </option>
                  ))}
                </select>
              </div>
              <div className="grid grid-cols-2 gap-4">
                <InputField label="Date" type="date" name="date" value={form.date} onChange={handleChange} />
                <InputField label="Time" type="time" name="time" value={form.time} onChange={handleChange} />
              </div>
              <div className="grid grid-cols-2 gap-4">
                <InputField label="Hall" name="hall_name" value={form.hall_name} onChange={handleChange} placeholder="Hall 1" />
                <InputField label="Price ($)" type="number" name="price" value={form.price} onChange={handleChange} placeholder="8" />
              </div>

              <div className="flex justify-end gap-3 pt-2">
                <button
                  type="button"
                  onClick={() => setShowForm(false)}
                  className="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-slate-400"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={saving}
                  className="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                  {saving ? "Saving..." : "Save Showtime"}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </AdminLayout>
  );
};

export default ManageShowtimesPage;
