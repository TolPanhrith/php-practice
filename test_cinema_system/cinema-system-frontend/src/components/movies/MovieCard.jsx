import { Link } from "react-router-dom";

const MovieCard = ({ movie }) => {
  return (
    <Link
      to={`/movies/${movie.id}`}
      className="group overflow-hidden rounded-2xl bg-white shadow-md ring-1 ring-slate-100 transition hover:-translate-y-1 hover:shadow-xl"
    >
      <div className="aspect-[2/3] w-full overflow-hidden bg-slate-200">
        {movie.poster_url ? (
          <img
            src={movie.poster_url}
            alt={movie.title}
            className="h-full w-full object-cover transition duration-300 group-hover:scale-105"
          />
        ) : (
          <div className="flex h-full w-full items-center justify-center text-4xl text-slate-400">
            🎬
          </div>
        )}
      </div>
      <div className="p-4">
        <h3 className="line-clamp-1 font-bold text-slate-900">{movie.title}</h3>
        <p className="mt-1 line-clamp-1 text-xs text-slate-500">
          {movie.genre || "Genre TBA"} · {movie.duration_minutes ? `${movie.duration_minutes} min` : "—"}
        </p>
        {movie.rating && (
          <span className="mt-2 inline-block rounded-md bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-600">
            {movie.rating}
          </span>
        )}
      </div>
    </Link>
  );
};

export default MovieCard;
