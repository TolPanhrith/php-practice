import { useState } from "react";
import { useNavigate } from "react-router-dom";
import InputField from "../../components/auth/InputField";
import { checkInBooking } from "../../services/bookingService";

const StaffPage = () => {
  const navigate = useNavigate();
  const [code, setCode] = useState("");
  const [result, setResult] = useState(null);
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);

  const handleLogout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    navigate("/login");
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError("");
    setResult(null);
    setLoading(true);
    try {
      const res = await checkInBooking(code.trim());
      setResult(res.data?.data || res.data);
    } catch (err) {
      setError(err.response?.data?.message || "Couldn't verify this booking code.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-slate-50">
      <header className="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-4">
        <div className="flex items-center gap-2">
          <span className="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold text-white">
            S
          </span>
          <span className="font-bold text-slate-900">Staff Check-In Desk</span>
        </div>
        <button
          onClick={handleLogout}
          className="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 hover:border-indigo-600 hover:text-indigo-600"
        >
          Log out
        </button>
      </header>

      <main className="mx-auto max-w-md px-4 py-12">
        <div className="rounded-2xl bg-white p-8 shadow-xl ring-1 ring-slate-100">
          <h1 className="text-xl font-bold text-slate-900">Check In a Ticket</h1>
          <p className="mt-1 text-sm text-slate-500">
            Enter the guest's booking code to verify and check them in.
          </p>

          {error && (
            <div className="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">{error}</div>
          )}

          {result && (
            <div className="mt-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
              Checked in {result.user?.name || "guest"} · Seats:{" "}
              {(result.seats || []).map((s) => `${s.row}${s.number}`).join(", ") || "—"}
            </div>
          )}

          <form onSubmit={handleSubmit} className="mt-6 space-y-5">
            <InputField
              label="Booking code"
              name="code"
              value={code}
              onChange={(e) => setCode(e.target.value)}
              placeholder="e.g. CIN-4821"
            />
            <button
              type="submit"
              disabled={loading || !code}
              className="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
            >
              {loading ? "Checking..." : "Check In"}
            </button>
          </form>
        </div>
      </main>
    </div>
  );
};

export default StaffPage;
