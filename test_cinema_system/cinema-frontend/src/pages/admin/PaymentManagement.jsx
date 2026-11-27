import { useEffect, useState } from "react";
import paymentApi from "../../api/paymentApi";
import DataTable from "../../components/DataTable";
import Alert from "../../components/Alert";

export default function PaymentManagement() {
  const [payments, setPayments] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    paymentApi
      .getAll()
      .then((res) => setPayments(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load payments."))
      .finally(() => setLoading(false));
  }, []);

  return (
    <div className="admin-section">
      <div className="admin-section-header">
        <h2>Payments</h2>
      </div>

      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading...</p>
      ) : (
        <DataTable
          columns={[
            { key: "id", label: "ID" },
            { key: "bookingId", label: "Booking ID" },
            { key: "customerName", label: "Customer", render: (r) => r.customer?.name || r.customerName },
            { key: "amount", label: "Amount", render: (r) => `$${Number(r.amount).toFixed(2)}` },
            { key: "method", label: "Method" },
            { key: "status", label: "Status", render: (r) => <span className={`badge badge-${(r.status || "").toLowerCase()}`}>{r.status}</span> },
            { key: "createdAt", label: "Date" },
          ]}
          rows={payments}
          actions={false}
        />
      )}
    </div>
  );
}
