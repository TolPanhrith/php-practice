import { useEffect, useState, useRef } from "react";
import { useParams, useLocation } from "react-router-dom";
import { QRCodeCanvas } from "qrcode.react";
import bookingApi from "../../api/bookingApi";
import Alert from "../../components/Alert";

export default function TicketView() {
  const { id } = useParams();
  const { state } = useLocation();
  const [booking, setBooking] = useState(state?.booking || null);
  const [error, setError] = useState("");
  const qrRef = useRef(null);

  useEffect(() => {
    if (booking) return;
    bookingApi
      .getById(id)
      .then((res) => setBooking(res.data.data || res.data))
      .catch((err) => setError(err.response?.data?.message || "Ticket not found."));
  }, [id, booking]);

  const handleDownload = () => {
    const canvas = qrRef.current?.querySelector("canvas");
    if (!canvas) return;
    const url = canvas.toDataURL("image/png");
    const link = document.createElement("a");
    link.href = url;
    link.download = `ticket-${booking.ticketCode || booking.id}.png`;
    link.click();
  };

  if (error) return <div className="page-container"><Alert type="error" message={error} /></div>;
  if (!booking) return <div className="page-container">Loading ticket...</div>;

  const ticketCode = booking.ticketCode || booking.id;

  return (
    <div className="page-container">
      <div className="ticket-card">
        <h2>{booking.movieTitle}</h2>
        <p className="movie-meta">
          {booking.cinemaName} — {booking.roomName}
        </p>
        <p className="movie-meta">
          {booking.showDate || booking.date} · {booking.showTime || booking.time}
        </p>
        <p>Seats: <b>{(booking.seats || []).map((s) => s.seatCode || s.number).join(", ")}</b></p>
        <p>Status: <span className={`badge badge-${(booking.status || "").toLowerCase()}`}>{booking.status}</span></p>

        <div className="ticket-qr" ref={qrRef}>
          <QRCodeCanvas value={String(ticketCode)} size={200} />
        </div>
        <p className="ticket-code">Ticket Code: {ticketCode}</p>

        <button className="btn btn-primary" onClick={handleDownload}>
          Download Ticket
        </button>
      </div>
    </div>
  );
}
