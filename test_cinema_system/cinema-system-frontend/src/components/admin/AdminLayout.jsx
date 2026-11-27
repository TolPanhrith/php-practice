import { Link, useLocation, useNavigate } from "react-router-dom";

const links = [
  { to: "/admin", label: "Overview", exact: true },
  { to: "/admin/movies", label: "Movies" },
  { to: "/admin/showtimes", label: "Showtimes" },
  { to: "/admin/bookings", label: "Bookings" },
];

const AdminLayout = ({ title, children }) => {
  const location = useLocation();
  const navigate = useNavigate();

  const handleLogout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    navigate("/login");
  };

  const isActive = (link) =>
    link.exact ? location.pathname === link.to : location.pathname.startsWith(link.to);

  return (
    <div className="min-h-screen bg-slate-100">
      <div className="flex">
        <aside className="hidden w-60 shrink-0 flex-col border-r border-slate-200 bg-slate-900 p-5 text-white sm:flex sm:min-h-screen">
          <div className="flex items-center gap-2">
            <span className="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold">
              S
            </span>
            <span className="font-bold">Cinema Admin</span>
          </div>

          <nav className="mt-8 flex flex-1 flex-col gap-1">
            {links.map((link) => (
              <Link
                key={link.to}
                to={link.to}
                className={`rounded-lg px-3 py-2.5 text-sm font-medium transition ${
                  isActive(link)
                    ? "bg-indigo-600 text-white"
                    : "text-slate-300 hover:bg-slate-800 hover:text-white"
                }`}
              >
                {link.label}
              </Link>
            ))}
          </nav>

          <button
            onClick={handleLogout}
            className="mt-4 rounded-lg border border-slate-700 px-3 py-2.5 text-left text-sm font-medium text-slate-300 hover:border-red-500 hover:text-red-400"
          >
            Log out
          </button>
        </aside>

        <main className="flex-1 p-6 sm:p-8">
          <h1 className="text-2xl font-bold text-slate-900">{title}</h1>
          <div className="mt-6">{children}</div>
        </main>
      </div>
    </div>
  );
};

export default AdminLayout;
