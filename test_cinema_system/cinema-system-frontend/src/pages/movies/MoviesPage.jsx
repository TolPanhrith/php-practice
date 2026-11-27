import { useEffect, useState } from "react";
import MainLayout from "../../components/layout/MainLayout";
import MovieCard from "../../components/movies/MovieCard";
import { getMovies } from "../../services/movieService";

const MoviesPage = () => {
  const [movies, setMovies] = useState([]);
  const [search, setSearch] = useState("");
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let active = true;
    setLoading(true);
    setError("");
    getMovies()
      .then((res) => {
        if (!active) return;
        const data = res.data?.data || res.data || [];
        setMovies(Array.isArray(data) ? data : []);
      })
      .catch((err) => {
        if (!active) return;
        setError(
          err.response?.data?.message ||
            "Couldn't load movies right now. Please try again shortly."
        );
      })
      .finally(() => active && setLoading(false));
    return () => {
      active = false;
    };
  }, []);

  const filtered = movies.filter((m) =>
    (m.title || "").toLowerCase().includes(search.toLowerCase())
  );

  return (
    <MainLayout>
      <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 className="text-2xl font-bold text-slate-900">Now Showing</h1>
          <p className="mt-1 text-sm text-slate-500">
            Pick a movie to see showtimes and book your seats.
          </p>
        </div>
        <input
          type="text"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
          placeholder="Search movies..."
          className="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 sm:w-64"
        />
      </div>

      {error && (
        <div className="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">
          {error}
        </div>
      )}

      {loading ? (
        <div className="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5">
          {Array.from({ length: 10 }).map((_, i) => (
            <div key={i} className="aspect-[2/3] animate-pulse rounded-2xl bg-slate-200" />
          ))}
        </div>
      ) : filtered.length === 0 ? (
        <div className="rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center">
          <p className="text-4xl">🍿</p>
          <p className="mt-3 font-semibold text-slate-700">No movies found</p>
          <p className="text-sm text-slate-500">
            Try a different search, or check back soon for new releases.
          </p>
        </div>
      ) : (
        <div className="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5">
          {filtered.map((movie) => (
            <MovieCard key={movie.id} movie={movie} />
          ))}
        </div>
      )}
    </MainLayout>
  );
};

export default MoviesPage;
