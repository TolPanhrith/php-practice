import { useEffect, useState } from "react";
import AdminLayout from "../../components/admin/AdminLayout";
import InputField from "../../components/auth/InputField";
import {
  createMovie,
  deleteMovie,
  getMovies,
  updateMovie,
} from "../../services/movieService";

const emptyForm = {
  title: "",
  genre: "",
  duration_minutes: "",
  rating: "",
  poster_url: "",
  synopsis: "",
};

const ManageMoviesPage = () => {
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
    getMovies()
      .then((res) => {
        const data = res.data?.data || res.data || [];
        setMovies(Array.isArray(data) ? data : []);
      })
      .catch((err) => {
        setError(err.response?.data?.message || "Couldn't load movies.");
      })
      .finally(() => setLoading(false));
  };

  useEffect(load, []);

  const openCreate = () => {
    setEditingId(null);
    setForm(emptyForm);
    setShowForm(true);
  };

  const openEdit = (movie) => {
    setEditingId(movie.id);
    setForm({
      title: movie.title || "",
      genre: movie.genre || "",
      duration_minutes: movie.duration_minutes || "",
      rating: movie.rating || "",
      poster_url: movie.poster_url || "",
      synopsis: movie.synopsis || "",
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
        await updateMovie(editingId, form);
      } else {
        await createMovie(form);
      }
      setShowForm(false);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Couldn't save this movie.");
    } finally {
      setSaving(false);
    }
  };

  const handleDelete = async (id) => {
    if (!window.confirm("Remove this movie? This can't be undone.")) return;
    try {
      await deleteMovie(id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Couldn't remove this movie.");
    }
  };

  return (
    <AdminLayout title="Movies">
      <div className="mb-5 flex justify-end">
        <button
          onClick={openCreate}
          className="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-indigo-700"
        >
          + Add Movie
        </button>
      </div>

      {error && (
        <div className="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>
      )}

      <div className="overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-slate-100">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
              <th className="px-5 py-3">Title</th>
              <th className="px-5 py-3">Genre</th>
              <th className="px-5 py-3">Duration</th>
              <th className="px-5 py-3">Rating</th>
              <th className="px-5 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {loading ? (
              <tr>
                <td colSpan={5} className="px-5 py-8 text-center text-slate-400">
                  Loading...
                </td>
              </tr>
            ) : movies.length === 0 ? (
              <tr>
                <td colSpan={5} className="px-5 py-8 text-center text-slate-400">
                  No movies yet — add your first one.
                </td>
              </tr>
            ) : (
              movies.map((movie) => (
                <tr key={movie.id} className="hover:bg-slate-50">
                  <td className="px-5 py-3 font-semibold text-slate-900">{movie.title}</td>
                  <td className="px-5 py-3 text-slate-500">{movie.genre || "—"}</td>
                  <td className="px-5 py-3 text-slate-500">
                    {movie.duration_minutes ? `${movie.duration_minutes} min` : "—"}
                  </td>
                  <td className="px-5 py-3 text-slate-500">{movie.rating || "—"}</td>
                  <td className="px-5 py-3">
                    <div className="flex justify-end gap-2">
                      <button
                        onClick={() => openEdit(movie)}
                        className="rounded-md px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50"
                      >
                        Edit
                      </button>
                      <button
                        onClick={() => handleDelete(movie.id)}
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
              {editingId ? "Edit Movie" : "Add Movie"}
            </h2>
            <form onSubmit={handleSubmit} className="mt-5 space-y-4">
              <InputField label="Title" name="title" value={form.title} onChange={handleChange} placeholder="Movie title" />
              <div className="grid grid-cols-2 gap-4">
                <InputField label="Genre" name="genre" value={form.genre} onChange={handleChange} placeholder="Action" />
                <InputField label="Rating" name="rating" value={form.rating} onChange={handleChange} placeholder="PG-13" />
              </div>
              <InputField
                label="Duration (minutes)"
                name="duration_minutes"
                type="number"
                value={form.duration_minutes}
                onChange={handleChange}
                placeholder="120"
              />
              <InputField
                label="Poster URL"
                name="poster_url"
                value={form.poster_url}
                onChange={handleChange}
                placeholder="https://..."
              />
              <div className="space-y-2">
                <label className="block text-sm font-medium text-gray-700">Synopsis</label>
                <textarea
                  name="synopsis"
                  value={form.synopsis}
                  onChange={handleChange}
                  rows={3}
                  placeholder="What's this movie about?"
                  className="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100"
                />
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
                  {saving ? "Saving..." : "Save Movie"}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </AdminLayout>
  );
};

export default ManageMoviesPage;
