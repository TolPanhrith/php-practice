import { useState } from "react";
import { useLocation, useNavigate } from "react-router-dom";
import bookingApi from "../../api/bookingApi";
import paymentApi from "../../api/paymentApi";
import Alert from "../../components/Alert";

export default function Checkout() {
  const { state } = useLocation();
  const navigate = useNavigate();
  const [method, setMethod] = useState("CARD");
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);

  if (!state) {
    return (
      <div className="page-container">
        <Alert type="error" message="No booking data found. Please start again from seat selection." />
      </div>
    );
  }

  const { showtime, seats, total, showtimeId } = state;

  const handlePay = async (e) => {
    e.preventDefault();
    setError("");
    setLoading(true);
    try {
      const bookingRes = await bookingApi.checkout({
        showtimeId,
        seatIds: seats.map((s) => s.id),
      });
      const booking = bookingRes.data.data || bookingRes.data;

      const paymentRes = await paymentApi.pay({
        bookingId: booking.id,
        method,
        amount: total,
      });
      const payment = paymentRes.data.data || paymentRes.data;

      navigate(`/ticket/${booking.id}`, {
        state: { booking, payment },
      });
    } catch (err) {
      setError(err.response?.data?.message || "Payment failed. Please try again.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="page-container">
      <h1>Checkout</h1>

      <div className="checkout-summary">
        <h3>Order Summary</h3>
        {showtime && (
          <p>
            {showtime.movieTitle} · {showtime.startTime || showtime.time} ·{" "}
            {showtime.cinemaName} — {showtime.roomName}
          </p>
        )}
        <p>Seats: {seats.map((s) => s.seatCode || s.number).join(", ")}</p>
        <p className="checkout-total">Total: ${total.toFixed(2)}</p>
      </div>

      <form className="payment-form" onSubmit={handlePay}>
        <Alert type="error" message={error} />
        <h3>Payment Method</h3>
        <div className="payment-methods">
          {["CARD", "ABA_PAY", "CASH"].map((m) => (
            <label key={m} className={`payment-option ${method === m ? "selected" : ""}`}>
              <input
                type="radio"
                name="method"
                value={m}
                checked={method === m}
                onChange={() => setMethod(m)}
              />
              {m.replace("_", " ")}
            </label>
          ))}
        </div>

        <button className="btn btn-primary btn-lg btn-block" disabled={loading}>
          {loading ? "Processing..." : `Pay $${total.toFixed(2)}`}
        </button>
      </form>
    </div>
  );
}
