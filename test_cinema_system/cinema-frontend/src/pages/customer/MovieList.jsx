import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import movieApi from "../../api/movieApi";
import categoryApi from "../../api/categoryApi";
import Alert from "../../components/Alert";

export default function MovieList() {
  const [movies, setMovies] = useState([]);
  const [categories, setCategories] = useState([]);
  const [keyword, setKeyword] = useState("");
  const [categoryId, setCategoryId] = useState("");
  const [status, setStatus] = useState(""); // NOW_SHOWING / COMING_SOON
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  const loadMovies = async (params = {}) => {
    setLoading(true);
    setError("");
    try {
      const res = await movieApi.filter(params);
      setMovies(res.data.data || res.data || []);
    } catch (err) {
      setError(err.response?.data?.message || "Failed to load movies.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadMovies();
    categoryApi
      .getAll()
      .then((res) => setCategories(res.data.data || res.data || []))
      .catch(() => {});
  }, []);

  const handleFilter = (e) => {
    e.preventDefault();
    loadMovies({ keyword, categoryId, status });
  };

  return (
    <div className="page-container">
      <h1>Movies</h1>

      <form className="filter-bar" onSubmit={handleFilter}>
        <input
          placeholder="Search movies..."
          value={keyword}
          onChange={(e) => setKeyword(e.target.value)}
        />
        <select value={categoryId} onChange={(e) => setCategoryId(e.target.value)}>
          <option value="">All categories</option>
          {categories.map((c) => (
            <option key={c.id} value={c.id}>
              {c.name}
            </option>
          ))}
        </select>
        <select value={status} onChange={(e) => setStatus(e.target.value)}>
          <option value="">All</option>
          <option value="NOW_SHOWING">Now Showing</option>
          <option value="COMING_SOON">Coming Soon</option>
        </select>
        <button className="btn btn-primary" type="submit">
          Filter
        </button>
      </form>

      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading movies...</p>
      ) : (
        <div className="movie-grid">
          {movies.map((movie) => (
            <Link to={`/movies/${movie.id}`} key={movie.id} className="movie-card">
              <img
                src={movie.posterUrl || "https://placehold.co/300x420?text=No+Poster"}
                alt={movie.title}
              />
              <div className="movie-card-body">
                <h3>{movie.title}</h3>
                <p className="movie-meta">
                  {movie.category?.name || movie.categoryName} ·{" "}
                  {movie.durationMinutes || movie.duration} min
                </p>
              </div>
            </Link>
          ))}
          {movies.length === 0 && <p className="empty-state">No movies found.</p>}
        </div>
      )}
    </div>
  );
}
