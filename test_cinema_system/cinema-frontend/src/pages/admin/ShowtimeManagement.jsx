import { useEffect, useState } from "react";
import GenericCrudPage from "../../components/GenericCrudPage";
import showtimeApi from "../../api/showtimeApi";
import movieApi from "../../api/movieApi";
import roomApi from "../../api/roomApi";

export default function ShowtimeManagement() {
  const [movieOptions, setMovieOptions] = useState([]);
  const [roomOptions, setRoomOptions] = useState([]);

  useEffect(() => {
    movieApi.getAll().then((res) => {
      const movies = res.data.data || res.data || [];
      setMovieOptions(movies.map((m) => ({ value: m.id, label: m.title })));
    });
    roomApi.getAll().then((res) => {
      const rooms = res.data.data || res.data || [];
      setRoomOptions(rooms.map((r) => ({ value: r.id, label: `${r.name} (${r.cinema?.name || r.cinemaName || ""})` })));
    });
  }, []);

  return (
    <GenericCrudPage
      title="Showtimes"
      api={showtimeApi}
      columns={[
        { key: "id", label: "ID" },
        { key: "movieTitle", label: "Movie", render: (row) => row.movie?.title || row.movieTitle },
        { key: "roomName", label: "Room", render: (row) => row.room?.name || row.roomName },
        { key: "date", label: "Date" },
        { key: "startTime", label: "Start Time" },
      ]}
      fields={[
        { name: "movieId", label: "Movie", type: "select", options: movieOptions, required: true },
        { name: "roomId", label: "Room", type: "select", options: roomOptions, required: true },
        { name: "date", label: "Date", type: "date", required: true },
        { name: "startTime", label: "Start Time", type: "time", required: true },
      ]}
      emptyForm={{ movieId: "", roomId: "", date: "", startTime: "" }}
    />
  );
}
