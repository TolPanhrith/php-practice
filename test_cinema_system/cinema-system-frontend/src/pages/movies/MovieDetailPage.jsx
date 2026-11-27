import { useEffect, useMemo, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import MainLayout from "../../components/layout/MainLayout";
import { getMovieById, getShowtimesByMovie } from "../../services/movieService";

const MovieDetailPage = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const [movie, setMovie] = useState(null);
  const [showtimes, setShowtimes] = useState([]);
  const [selectedDate, setSelectedDate] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let active = true;
    setLoading(true);
    setError("");
    Promise.all([getMovieById(id), getShowtimesByMovie(id)])
      .then(([movieRes, showtimesRes]) => {
        if (!active) return;
        setMovie(movieRes.data?.data || movieRes.data || null);
        const list = showtimesRes.data?.data || showtimesRes.data || [];
        setShowtimes(Array.isArray(list) ? list : []);
      })
      .catch((err) => {
        if (!active) return;
        setError(
          err.response?.data?.message ||
            "Couldn't load this movie right now. Please try again shortly."
        );
      })
      .finally(() => active && setLoading(false));
    return () => {
      active = false;
    };
  }, [id]);

  const dates = useMemo(() => {
    const unique = [...new Set(showtimes.map((s) => s.date || s.starts_at?.slice(0, 10)))];
    return unique.filter(Boolean).sort();
  }, [showtimes]);

  const activeDate = selectedDate || dates[0];

  const showtimesForDate = showtimes.filter(
    (s) => (s.date || s.starts_at?.slice(0, 10)) === activeDate
  );

  if (loading) {
    return (
      <MainLayout>
        <div className="animate-pulse space-y-6">
          <div className="h-64 w-full rounded-2xl bg-slate-200" />
          <div className="h-6 w-1/3 rounded bg-slate-200" />
          <div className="h-4 w-2/3 rounded bg-slate-200" />
        </div>
      </MainLayout>
    );
  }

  if (error || !movie) {
    return (
      <MainLayout>
        <div className="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">
          {error || "Movie not found."}
        </div>
      </MainLayout>
    );
  }

  return (
    <MainLayout>
      <div className="grid gap-8 md:grid-cols-[280px_1fr]">
        <div className="aspect-[2/3] overflow-hidden rounded-2xl bg-slate-200 shadow-lg">
          {movie.poster_url ? (
            <img src={movie.poster_url} alt={movie.title} className="h-full w-full object-cover" />
          ) : (
            <div className="flex h-full w-full items-center justify-center text-5xl text-slate-400">
              🎬
            </div>
          )}
        </div>

        <div>
          <h1 className="text-3xl font-bold text-slate-900">{movie.title}</h1>
          <div className="mt-2 flex flex-wrap gap-2 text-xs font-semibold text-indigo-600">
            {movie.rating && (
              <span className="rounded-md bg-indigo-50 px-2 py-1">{movie.rating}</span>
            )}
            {movie.genre && (
              <span className="rounded-md bg-slate-100 px-2 py-1 text-slate-600">{movie.genre}</span>
            )}
            {movie.duration_minutes && (
              <span className="rounded-md bg-slate-100 px-2 py-1 text-slate-600">
                {movie.duration_minutes} min
              </span>
            )}
          </div>
          <p className="mt-4 text-sm leading-relaxed text-slate-600">
            {movie.synopsis || "Synopsis coming soon."}
          </p>

          <div className="mt-8 rounded-2xl bg-white p-6 shadow-md ring-1 ring-slate-100">
            <h2 className="font-bold text-slate-900">Showtimes</h2>

            {dates.length === 0 ? (
              <p className="mt-3 text-sm text-slate-500">
                No showtimes scheduled yet — check back soon.
              </p>
            ) : (
              <>
                <div className="mt-4 flex flex-wrap gap-2">
                  {dates.map((date) => (
                    <button
                      key={date}
                      onClick={() => setSelectedDate(date)}
                      className={`rounded-lg px-3 py-2 text-sm font-semibold transition ${
                        date === activeDate
                          ? "bg-indigo-600 text-white shadow"
                          : "bg-slate-100 text-slate-600 hover:bg-slate-200"
                      }`}
                    >
                      {new Date(date).toLocaleDateString(undefined, {
                        weekday: "short",
                        month: "short",
                        day: "numeric",
                      })}
                    </button>
                  ))}
                </div>

                <div className="mt-4 flex flex-wrap gap-3">
                  {showtimesForDate.map((s) => (
                    <button
                      key={s.id}
                      onClick={() => navigate(`/booking/${s.id}`)}
                      className="rounded-lg border border-indigo-200 px-4 py-2 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-600 hover:text-white"
                    >
                      {s.time || s.starts_at?.slice(11, 16)}
                      {s.hall_name ? ` · ${s.hall_name}` : ""}
                    </button>
                  ))}
                </div>
              </>
            )}
          </div>
        </div>
      </div>
    </MainLayout>
  );
};

export default MovieDetailPage;
