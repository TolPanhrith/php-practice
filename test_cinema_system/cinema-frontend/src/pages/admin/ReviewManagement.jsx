import { useEffect, useState } from "react";
import reviewApi from "../../api/reviewApi";
import DataTable from "../../components/DataTable";
import Alert from "../../components/Alert";

export default function ReviewManagement() {
  const [reviews, setReviews] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  const load = () => {
    setLoading(true);
    reviewApi
      .getAll()
      .then((res) => setReviews(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load reviews."))
      .finally(() => setLoading(false));
  };

  useEffect(load, []);

  const handleDelete = async (row) => {
    if (!window.confirm("Delete this review?")) return;
    try {
      await reviewApi.remove(row.id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Delete failed.");
    }
  };

  return (
    <div className="admin-section">
      <div className="admin-section-header">
        <h2>Reviews</h2>
      </div>

      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading...</p>
      ) : (
        <DataTable
          columns={[
            { key: "id", label: "ID" },
            { key: "movieTitle", label: "Movie", render: (r) => r.movie?.title || r.movieTitle },
            { key: "userName", label: "Customer", render: (r) => r.user?.name || r.userName },
            { key: "rating", label: "Rating", render: (r) => "★".repeat(r.rating) },
            { key: "comment", label: "Comment" },
          ]}
          rows={reviews}
          onDelete={handleDelete}
        />
      )}
    </div>
  );
}
