const BookingHistoryCard = ({ booking }) => {
  const movieTitle = booking.showtime?.movie?.title || booking.movie_title || "Movie";
  const dateLabel = booking.showtime?.starts_at
    ? new Date(booking.showtime.starts_at).toLocaleString(undefined, {
        weekday: "short",
        month: "short",
        day: "numeric",
        hour: "numeric",
        minute: "2-digit",
      })
    : booking.date || "";

  return (
    <div className="flex items-center justify-between gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
      <div>
        <p className="font-bold text-slate-900">{movieTitle}</p>
        <p className="mt-1 text-xs text-slate-500">{dateLabel}</p>
        <p className="mt-1 text-xs text-slate-500">
          Seats: {(booking.seats || []).map((s) => `${s.row}${s.number}`).join(", ") || "—"}
        </p>
      </div>
      <div className="text-right">
        <span
          className={`inline-block rounded-md px-2 py-1 text-xs font-semibold ${
            booking.status === "cancelled"
              ? "bg-red-50 text-red-500"
              : booking.status === "checked_in"
              ? "bg-green-50 text-green-600"
              : "bg-indigo-50 text-indigo-600"
          }`}
        >
          {booking.status || "confirmed"}
        </span>
        <p className="mt-2 text-xs text-slate-400">Code: {booking.code || booking.id}</p>
      </div>
    </div>
  );
};

export default BookingHistoryCard;
