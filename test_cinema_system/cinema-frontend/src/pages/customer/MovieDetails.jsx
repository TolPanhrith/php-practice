import { useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import movieApi from "../../api/movieApi";
import reviewApi from "../../api/reviewApi";
import { useAuth } from "../../context/AuthContext";
import Alert from "../../components/Alert";

export default function MovieDetails() {
  const { id } = useParams();
  const navigate = useNavigate();
  const { user } = useAuth();
  const [movie, setMovie] = useState(null);
  const [reviews, setReviews] = useState([]);
  const [newReview, setNewReview] = useState({ rating: 5, comment: "" });
  const [error, setError] = useState("");
  const [reviewError, setReviewError] = useState("");

  const loadMovie = () => {
    movieApi
      .getById(id)
      .then((res) => setMovie(res.data.data || res.data))
      .catch((err) => setError(err.response?.data?.message || "Movie not found."));
  };

  const loadReviews = () => {
    reviewApi
      .getByMovie(id)
      .then((res) => setReviews(res.data.data || res.data || []))
      .catch(() => {});
  };

  useEffect(() => {
    loadMovie();
    loadReviews();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [id]);

  const handleReviewSubmit = async (e) => {
    e.preventDefault();
    setReviewError("");
    try {
      await reviewApi.create({ movieId: id, ...newReview });
      setNewReview({ rating: 5, comment: "" });
      loadReviews();
    } catch (err) {
      setReviewError(err.response?.data?.message || "Could not submit review.");
    }
  };

  if (error) return <div className="page-container"><Alert type="error" message={error} /></div>;
  if (!movie) return <div className="page-container">Loading...</div>;

  return (
    <div className="page-container">
      <div className="movie-details">
        <img
          src={movie.posterUrl || "https://placehold.co/320x460?text=No+Poster"}
          alt={movie.title}
          className="movie-details-poster"
        />
        <div className="movie-details-info">
          <h1>{movie.title}</h1>
          <p className="movie-meta">
            {movie.category?.name || movie.categoryName} ·{" "}
            {movie.durationMinutes || movie.duration} min · {movie.releaseDate}
          </p>
          <p>{movie.description}</p>

          {movie.trailerUrl && (
            <div className="trailer-wrap">
              <iframe
                width="100%"
                height="320"
                src={movie.trailerUrl}
                title="Trailer"
                allowFullScreen
              />
            </div>
          )}

          <button
            className="btn btn-primary btn-lg"
            onClick={() => navigate(`/book/${movie.id}`)}
          >
            Book Tickets
          </button>
        </div>
      </div>

      <section className="reviews-section">
        <h2>Reviews</h2>

        {user?.role === "CUSTOMER" && (
          <form className="review-form" onSubmit={handleReviewSubmit}>
            <Alert type="error" message={reviewError} />
            <label>Rating</label>
            <select
              value={newReview.rating}
              onChange={(e) =>
                setNewReview({ ...newReview, rating: Number(e.target.value) })
              }
            >
              {[5, 4, 3, 2, 1].map((r) => (
                <option key={r} value={r}>
                  {r} ★
                </option>
              ))}
            </select>
            <textarea
              placeholder="Share your thoughts..."
              value={newReview.comment}
              onChange={(e) =>
                setNewReview({ ...newReview, comment: e.target.value })
              }
              required
            />
            <button className="btn btn-primary" type="submit">
              Submit Review
            </button>
          </form>
        )}

        <ul className="review-list">
          {reviews.map((r) => (
            <li key={r.id} className="review-item">
              <div className="review-header">
                <b>{r.userName || r.user?.name || "Anonymous"}</b>
                <span>{"★".repeat(r.rating)}</span>
              </div>
              <p>{r.comment}</p>
            </li>
          ))}
          {reviews.length === 0 && <p className="empty-state">No reviews yet.</p>}
        </ul>
      </section>
    </div>
  );
}
