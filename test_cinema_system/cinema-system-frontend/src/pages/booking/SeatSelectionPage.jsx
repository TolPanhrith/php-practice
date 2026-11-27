import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import MainLayout from "../../components/layout/MainLayout";
import SeatMap from "../../components/booking/SeatMap";
import { createBooking, getShowtimeSeats } from "../../services/bookingService";

const PRICE_PER_SEAT = 8;

const SeatSelectionPage = () => {
  const { showtimeId } = useParams();
  const navigate = useNavigate();
  const [seats, setSeats] = useState([]);
  const [selected, setSelected] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    let active = true;
    setLoading(true);
    setError("");
    getShowtimeSeats(showtimeId)
      .then((res) => {
        if (!active) return;
        const data = res.data?.data || res.data || [];
        setSeats(Array.isArray(data) ? data : []);
      })
      .catch((err) => {
        if (!active) return;
        setError(
          err.response?.data?.message ||
            "Couldn't load the seat map. Please try again shortly."
        );
      })
      .finally(() => active && setLoading(false));
    return () => {
      active = false;
    };
  }, [showtimeId]);

  const toggleSeat = (seat) => {
    setSelected((prev) =>
      prev.some((s) => s.id === seat.id)
        ? prev.filter((s) => s.id !== seat.id)
        : [...prev, seat]
    );
  };

  const total = selected.length * PRICE_PER_SEAT;

  const handleConfirm = async () => {
    setError("");
    setSubmitting(true);
    try {
      const res = await createBooking({
        showtime_id: showtimeId,
        seat_ids: selected.map((s) => s.id),
      });
      const booking = res.data?.data || res.data;
      navigate("/booking/success", { state: { booking, seats: selected, total } });
    } catch (err) {
      setError(
        err.response?.data?.message || "Couldn't complete your booking. Please try again."
      );
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <MainLayout>
      <h1 className="text-2xl font-bold text-slate-900">Select Your Seats</h1>
      <p className="mt-1 text-sm text-slate-500">
        Tap a seat to select it. Booked seats are unavailable.
      </p>

      {error && (
        <div className="mt-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>
      )}

      <div className="mt-8 rounded-2xl bg-white p-6 shadow-md ring-1 ring-slate-100 sm:p-10">
        {loading ? (
          <div className="py-16 text-center text-sm text-slate-400">Loading seat map...</div>
        ) : seats.length === 0 ? (
          <div className="py-16 text-center text-sm text-slate-400">
            No seat map is available for this showtime yet.
          </div>
        ) : (
          <SeatMap seats={seats} selectedIds={selected.map((s) => s.id)} onToggle={toggleSeat} />
        )}
      </div>

      {selected.length > 0 && (
        <div className="sticky bottom-4 mt-6 flex flex-col items-center justify-between gap-4 rounded-2xl bg-white p-5 shadow-xl ring-1 ring-slate-100 sm:flex-row">
          <div className="text-sm text-slate-600">
            <span className="font-semibold text-slate-900">{selected.length} seat(s)</span>{" "}
            selected: {selected.map((s) => `${s.row}${s.number}`).join(", ")}
          </div>
          <div className="flex items-center gap-4">
            <span className="text-lg font-bold text-slate-900">${total.toFixed(2)}</span>
            <button
              onClick={handleConfirm}
              disabled={submitting}
              className="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
            >
              {submitting ? "Booking..." : "Confirm Booking"}
            </button>
          </div>
        </div>
      )}
    </MainLayout>
  );
};

export default SeatSelectionPage;
