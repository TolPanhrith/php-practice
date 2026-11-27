import { useEffect, useState } from "react";
import showtimeApi from "../../api/showtimeApi";
import DataTable from "../../components/DataTable";
import Alert from "../../components/Alert";

export default function StaffShowtimes() {
  const [showtimes, setShowtimes] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    showtimeApi
      .getAll()
      .then((res) => setShowtimes(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load showtimes."))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="admin-section">
      <h2>Showtimes</h2>
      <Alert type="error" message={error} />
      {loading ? (
        <p>Loading...</p>
      ) : (
        <DataTable
          columns={[
            { key: "id", label: "ID" },
            { key: "movieTitle", label: "Movie", render: (r) => r.movie?.title || r.movieTitle },
            { key: "roomName", label: "Room", render: (r) => r.room?.name || r.roomName },
            { key: "date", label: "Date" },
            { key: "startTime", label: "Start Time" },
          ]}
          rows={showtimes}
          actions={false}
        />
      )}
    </div>
  );
}
