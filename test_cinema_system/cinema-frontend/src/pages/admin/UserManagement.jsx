import { useEffect, useState } from "react";
import userApi from "../../api/userApi";
import DataTable from "../../components/DataTable";
import Modal from "../../components/Modal";
import Alert from "../../components/Alert";

const ROLES = ["CUSTOMER", "STAFF", "ADMIN"];

export default function UserManagement() {
  const [users, setUsers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [editing, setEditing] = useState(null);

  const load = () => {
    setLoading(true);
    userApi
      .getAll()
      .then((res) => setUsers(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load users."))
      .finally(() => setLoading(false));
  };

  useEffect(load, []);

  const handleRoleChange = async (id, role) => {
    try {
      await userApi.changeRole(id, role);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Could not update role.");
    }
  };

  const handleToggleStatus = async (row) => {
    try {
      await userApi.toggleStatus(row.id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Could not update status.");
    }
  };

  const handleDelete = async (row) => {
    if (!window.confirm(`Delete user "${row.name || row.email}"?`)) return;
    try {
      await userApi.remove(row.id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Delete failed.");
    }
  };

  return (
    <div className="admin-section">
      <div className="admin-section-header">
        <h2>Users</h2>
      </div>

      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading...</p>
      ) : (
        <DataTable
          columns={[
            { key: "id", label: "ID" },
            { key: "name", label: "Name" },
            { key: "email", label: "Email" },
            {
              key: "role",
              label: "Role",
              render: (row) => (
                <select
                  value={row.role}
                  onChange={(e) => handleRoleChange(row.id, e.target.value)}
                >
                  {ROLES.map((r) => (
                    <option key={r} value={r}>
                      {r}
                    </option>
                  ))}
                </select>
              ),
            },
            {
              key: "status",
              label: "Status",
              render: (row) => (
                <button
                  className={`badge badge-${row.active ? "active" : "inactive"}`}
                  onClick={() => handleToggleStatus(row)}
                >
                  {row.active ? "Active" : "Disabled"}
                </button>
              ),
            },
          ]}
          rows={users}
          onEdit={setEditing}
          onDelete={handleDelete}
        />
      )}

      {editing && (
        <Modal title="User Details" onClose={() => setEditing(null)}>
          <p><b>Name:</b> {editing.name}</p>
          <p><b>Email:</b> {editing.email}</p>
          <p><b>Phone:</b> {editing.phone || "-"}</p>
          <p><b>Role:</b> {editing.role}</p>
          <p><b>Joined:</b> {editing.createdAt || "-"}</p>
        </Modal>
      )}
    </div>
  );
}
