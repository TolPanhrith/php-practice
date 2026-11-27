import { Link, useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

export default function Navbar() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();

  const handleLogout = () => {
    logout();
    navigate("/login");
  };

  return (
    <header className="navbar">
      <Link to="/" className="navbar-brand">
        🎬 CinemaSys
      </Link>

      <nav className="navbar-links">
        <Link to="/movies">Movies</Link>
        {user?.role === "CUSTOMER" && (
          <>
            <Link to="/my-bookings">My Bookings</Link>
            <Link to="/profile">Profile</Link>
          </>
        )}
        {user?.role === "ADMIN" && <Link to="/admin">Admin Panel</Link>}
        {user?.role === "STAFF" && <Link to="/staff">Staff Panel</Link>}
      </nav>

      <div className="navbar-auth">
        {user ? (
          <>
            <span className="navbar-user">
              {user.name || user.email} · <b>{user.role}</b>
            </span>
            <button className="btn btn-outline" onClick={handleLogout}>
              Logout
            </button>
          </>
        ) : (
          <>
            <Link className="btn btn-outline" to="/login">
              Login
            </Link>
            <Link className="btn btn-primary" to="/register">
              Register
            </Link>
          </>
        )}
      </div>
    </header>
  );
}
