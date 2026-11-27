import { useState } from "react";
import { useAuth } from "../../context/AuthContext";
import authApi from "../../api/authApi";
import Alert from "../../components/Alert";

export default function Profile() {
  const { user, updateUser } = useAuth();
  const [form, setForm] = useState({
    name: user?.name || "",
    email: user?.email || "",
    phone: user?.phone || "",
  });
  const [pwForm, setPwForm] = useState({ oldPassword: "", newPassword: "" });
  const [msg, setMsg] = useState("");
  const [err, setErr] = useState("");
  const [pwMsg, setPwMsg] = useState("");
  const [pwErr, setPwErr] = useState("");

  const handleProfileSubmit = async (e) => {
    e.preventDefault();
    setMsg("");
    setErr("");
    try {
      const res = await authApi.updateProfile(form);
      updateUser(res.data.data || res.data || form);
      setMsg("Profile updated successfully.");
    } catch (error) {
      setErr(error.response?.data?.message || "Update failed.");
    }
  };

  const handlePasswordSubmit = async (e) => {
    e.preventDefault();
    setPwMsg("");
    setPwErr("");
    try {
      await authApi.changePassword(pwForm);
      setPwMsg("Password changed successfully.");
      setPwForm({ oldPassword: "", newPassword: "" });
    } catch (error) {
      setPwErr(error.response?.data?.message || "Could not change password.");
    }
  };

  return (
    <div className="page-container">
      <h1>My Profile</h1>

      <div className="two-col">
        <form className="form-card" onSubmit={handleProfileSubmit}>
          <h3>Profile Info</h3>
          <Alert type="success" message={msg} />
          <Alert type="error" message={err} />

          <label>Name</label>
          <input
            value={form.name}
            onChange={(e) => setForm({ ...form, name: e.target.value })}
          />

          <label>Email</label>
          <input
            type="email"
            value={form.email}
            onChange={(e) => setForm({ ...form, email: e.target.value })}
          />

          <label>Phone</label>
          <input
            value={form.phone}
            onChange={(e) => setForm({ ...form, phone: e.target.value })}
          />

          <button className="btn btn-primary">Save Changes</button>
        </form>

        <form className="form-card" onSubmit={handlePasswordSubmit}>
          <h3>Change Password</h3>
          <Alert type="success" message={pwMsg} />
          <Alert type="error" message={pwErr} />

          <label>Current Password</label>
          <input
            type="password"
            value={pwForm.oldPassword}
            onChange={(e) => setPwForm({ ...pwForm, oldPassword: e.target.value })}
            required
          />

          <label>New Password</label>
          <input
            type="password"
            value={pwForm.newPassword}
            onChange={(e) => setPwForm({ ...pwForm, newPassword: e.target.value })}
            required
            minLength={6}
          />

          <button className="btn btn-primary">Update Password</button>
        </form>
      </div>
    </div>
  );
}
