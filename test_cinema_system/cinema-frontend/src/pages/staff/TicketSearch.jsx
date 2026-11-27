import { useEffect, useRef, useState } from "react";
import { Html5Qrcode } from "html5-qrcode";
import bookingApi from "../../api/bookingApi";
import Alert from "../../components/Alert";

export default function TicketSearch() {
  const [code, setCode] = useState("");
  const [ticket, setTicket] = useState(null);
  const [error, setError] = useState("");
  const [msg, setMsg] = useState("");
  const [scanning, setScanning] = useState(false);
  const scannerRef = useRef(null);
  const readerId = "qr-reader";

  const search = async (ticketCode) => {
    setError("");
    setMsg("");
    setTicket(null);
    try {
      const res = await bookingApi.searchByTicketCode(ticketCode);
      setTicket(res.data.data || res.data);
    } catch (err) {
      setError(err.response?.data?.message || "Ticket not found.");
    }
  };

  const handleSearchSubmit = (e) => {
    e.preventDefault();
    if (code.trim()) search(code.trim());
  };

  const startScan = async () => {
    setScanning(true);
    setError("");
    setTimeout(async () => {
      try {
        const scanner = new Html5Qrcode(readerId);
        scannerRef.current = scanner;
        await scanner.start(
          { facingMode: "environment" },
          { fps: 10, qrbox: 250 },
          async (decodedText) => {
            setCode(decodedText);
            await search(decodedText);
            stopScan();
          },
          () => {}
        );
      } catch (err) {
        setError("Could not access camera. Check permissions or enter the code manually.");
        setScanning(false);
      }
    }, 100);
  };

  const stopScan = () => {
    if (scannerRef.current) {
      scannerRef.current
        .stop()
        .then(() => scannerRef.current.clear())
        .catch(() => {});
    }
    setScanning(false);
  };

  useEffect(() => () => stopScan(), []); // eslint-disable-line react-hooks/exhaustive-deps

  const handleValidate = async () => {
    try {
      const res = await bookingApi.validateTicket(ticket.ticketCode || ticket.id);
      setTicket(res.data.data || res.data);
      setMsg("Ticket validated.");
    } catch (err) {
      setError(err.response?.data?.message || "Validation failed.");
    }
  };

  const handleCheckIn = async () => {
    try {
      const res = await bookingApi.checkIn(ticket.ticketCode || ticket.id);
      setTicket(res.data.data || res.data);
      setMsg("Customer checked in.");
    } catch (err) {
      setError(err.response?.data?.message || "Check-in failed.");
    }
  };

  return (
    <div className="admin-section">
      <h2>Search / Scan Ticket</h2>

      <form className="filter-bar" onSubmit={handleSearchSubmit}>
        <input
          placeholder="Enter ticket code..."
          value={code}
          onChange={(e) => setCode(e.target.value)}
        />
        <button className="btn btn-primary" type="submit">
          Search
        </button>
        {!scanning ? (
          <button className="btn btn-outline" type="button" onClick={startScan}>
            📷 Scan QR
          </button>
        ) : (
          <button className="btn btn-danger" type="button" onClick={stopScan}>
            Stop Scan
          </button>
        )}
      </form>

      {scanning && <div id={readerId} className="qr-reader-box" />}

      <Alert type="error" message={error} />
      <Alert type="success" message={msg} />

      {ticket && (
        <div className="ticket-card staff-ticket-card">
          <h3>{ticket.movieTitle}</h3>
          <p className="movie-meta">
            {ticket.cinemaName} — {ticket.roomName} · {ticket.showDate || ticket.date}{" "}
            {ticket.showTime || ticket.time}
          </p>
          <p>Customer: {ticket.customerName || ticket.customer?.name}</p>
          <p>Seats: {(ticket.seats || []).map((s) => s.seatCode || s.number).join(", ")}</p>
          <p>
            Status: <span className={`badge badge-${(ticket.status || "").toLowerCase()}`}>{ticket.status}</span>
          </p>

          <div className="ticket-actions">
            <button className="btn btn-primary" onClick={handleValidate}>
              Validate Ticket
            </button>
            <button className="btn btn-primary" onClick={handleCheckIn}>
              Check-in Customer
            </button>
          </div>
        </div>
      )}
    </div>
  );
}
