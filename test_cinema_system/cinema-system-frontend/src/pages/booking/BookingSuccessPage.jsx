import { Link, useLocation, useNavigate } from "react-router-dom";
import MainLayout from "../../components/layout/MainLayout";

const BookingSuccessPage = () => {
  const { state } = useLocation();
  const navigate = useNavigate();

  if (!state?.booking) {
    return (
      <MainLayout>
        <div className="rounded-2xl bg-white p-10 text-center shadow-md ring-1 ring-slate-100">
          <p className="text-sm text-slate-500">No booking details to show.</p>
          <button
            onClick={() => navigate("/")}
            className="mt-4 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
          >
            Browse Movies
          </button>
        </div>
      </MainLayout>
    );
  }

  const { booking, seats, total } = state;

  return (
    <MainLayout>
      <div className="mx-auto max-w-md rounded-2xl bg-white p-8 text-center shadow-xl ring-1 ring-slate-100">
        <div className="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-2xl">
          ✓
        </div>
        <h1 className="mt-4 text-xl font-bold text-slate-900">Booking Confirmed</h1>
        <p className="mt-1 text-sm text-slate-500">
          Your tickets are booked. A confirmation has been sent to your email.
        </p>

        <div className="mt-6 space-y-2 rounded-xl bg-slate-50 p-5 text-left text-sm">
          <div className="flex justify-between">
            <span className="text-slate-500">Booking code</span>
            <span className="font-semibold text-slate-900">
              {booking.code || booking.id}
            </span>
          </div>
          <div className="flex justify-between">
            <span className="text-slate-500">Seats</span>
            <span className="font-semibold text-slate-900">
              {seats?.map((s) => `${s.row}${s.number}`).join(", ")}
            </span>
          </div>
          <div className="flex justify-between">
            <span className="text-slate-500">Total paid</span>
            <span className="font-semibold text-slate-900">${total?.toFixed(2)}</span>
          </div>
        </div>

        <div className="mt-8 flex gap-3">
          <Link
            to="/user"
            className="flex-1 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:border-indigo-600 hover:text-indigo-600"
          >
            My Bookings
          </Link>
          <Link
            to="/"
            className="flex-1 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
          >
            Browse More
          </Link>
        </div>
      </div>
    </MainLayout>
  );
};

export default BookingSuccessPage;
