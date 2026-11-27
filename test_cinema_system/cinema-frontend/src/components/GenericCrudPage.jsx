import { useEffect, useState } from "react";
import DataTable from "./DataTable";
import Modal from "./Modal";
import Alert from "./Alert";

// A reusable list + create/edit modal for simple CRUD resources.
// props:
//  - title: string
//  - api: { getAll, create, update, remove }
//  - columns: [{ key, label, render? }]   (table display)
//  - fields: [{ name, label, type, options?: [{value,label}], required? }]  (form inputs)
//  - emptyForm: default object shape for "create new"
//  - transformBeforeSubmit?: (form) => payload
export default function GenericCrudPage({
  title,
  api,
  columns,
  fields,
  emptyForm,
  transformBeforeSubmit,
}) {
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [showModal, setShowModal] = useState(false);
  const [editing, setEditing] = useState(null);
  const [form, setForm] = useState(emptyForm);

  const load = () => {
    setLoading(true);
    setError("");
    api
      .getAll()
      .then((res) => setRows(res.data.data || res.data || []))
      .catch((err) => setError(err.response?.data?.message || "Failed to load data."))
      .finally(() => setLoading(false));
  };

  useEffect(load, []); // eslint-disable-line react-hooks/exhaustive-deps

  const openCreate = () => {
    setEditing(null);
    setForm(emptyForm);
    setShowModal(true);
  };

  const openEdit = (row) => {
    setEditing(row);
    setForm({ ...emptyForm, ...row });
    setShowModal(true);
  };

  const handleChange = (name, value) => {
    setForm((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError("");
    const payload = transformBeforeSubmit ? transformBeforeSubmit(form) : form;
    try {
      if (editing) {
        await api.update(editing.id, payload);
      } else {
        await api.create(payload);
      }
      setShowModal(false);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Save failed.");
    }
  };

  const handleDelete = async (row) => {
    if (!window.confirm(`Delete "${row.name || row.title || row.id}"?`)) return;
    try {
      await api.remove(row.id);
      load();
    } catch (err) {
      setError(err.response?.data?.message || "Delete failed.");
    }
  };

  return (
    <div className="admin-section">
      <div className="admin-section-header">
        <h2>{title}</h2>
        <button className="btn btn-primary" onClick={openCreate}>
          + Add New
        </button>
      </div>

      <Alert type="error" message={error} />

      {loading ? (
        <p>Loading...</p>
      ) : (
        <DataTable columns={columns} rows={rows} onEdit={openEdit} onDelete={handleDelete} />
      )}

      {showModal && (
        <Modal title={editing ? `Edit ${title}` : `Add ${title}`} onClose={() => setShowModal(false)}>
          <form className="crud-form" onSubmit={handleSubmit}>
            {fields.map((f) => (
              <div className="form-group" key={f.name}>
                <label>{f.label}</label>
                {f.type === "select" ? (
                  <select
                    value={form[f.name] ?? ""}
                    required={f.required}
                    onChange={(e) => handleChange(f.name, e.target.value)}
                  >
                    <option value="">-- select --</option>
                    {(f.options || []).map((opt) => (
                      <option key={opt.value} value={opt.value}>
                        {opt.label}
                      </option>
                    ))}
                  </select>
                ) : f.type === "textarea" ? (
                  <textarea
                    value={form[f.name] ?? ""}
                    required={f.required}
                    onChange={(e) => handleChange(f.name, e.target.value)}
                  />
                ) : (
                  <input
                    type={f.type || "text"}
                    value={form[f.name] ?? ""}
                    required={f.required}
                    onChange={(e) =>
                      handleChange(
                        f.name,
                        f.type === "number" ? Number(e.target.value) : e.target.value
                      )
                    }
                  />
                )}
              </div>
            ))}
            <button className="btn btn-primary btn-block" type="submit">
              {editing ? "Update" : "Create"}
            </button>
          </form>
        </Modal>
      )}
    </div>
  );
}
