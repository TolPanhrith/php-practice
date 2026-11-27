import { NavLink } from "react-router-dom";

export default function Sidebar({ items, basePath }) {
  return (
    <aside className="sidebar">
      <ul>
        {items.map((item) => (
          <li key={item.path}>
            <NavLink
              to={`${basePath}/${item.path}`}
              className={({ isActive }) => (isActive ? "active" : "")}
              end={item.path === ""}
            >
              {item.icon} {item.label}
            </NavLink>
          </li>
        ))}
      </ul>
    </aside>
  );
}
