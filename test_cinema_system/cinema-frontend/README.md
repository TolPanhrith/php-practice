# Cinema System — Frontend (React + Vite)

Frontend-only React app for your Cinema Booking Platform, built to connect to your
existing backend API. No backend code included — set your API URL and go.

## 1. Setup

```bash
npm install
cp .env.example .env
```

Edit `.env` and point it at your backend:

```
VITE_API_BASE_URL=http://localhost:8080/api
```

## 2. Run

```bash
npm run dev
```

## 3. Build for production

```bash
npm run build
```

## Connecting to your backend

All API calls go through `src/api/axiosClient.js`, which reads `VITE_API_BASE_URL`
and attaches the JWT token (from `localStorage`) to every request as
`Authorization: Bearer <token>`. A 401 response auto-logs the user out and
redirects to `/login`.

Each resource has its own module in `src/api/` (e.g. `movieApi.js`,
`bookingApi.js`, `seatApi.js`...). **The endpoint paths and response shapes in
these files are my best guess at typical REST conventions** — since I don't
have your backend's actual routes, you will very likely need to adjust:

- The path strings, e.g. `/movies`, `/showtimes/filter`, `/bookings/checkout`
- The response shape unwrapping — code does `res.data.data || res.data` to
  handle either `{ data: [...] }` or a bare array/object; simplify once you
  know your backend's exact shape
- `AuthContext.jsx` — the shape of the login response (`{ token, user }`) and
  the `role` field values (`ADMIN` / `STAFF` / `CUSTOMER`) must match what
  your backend actually returns

Search for `TODO`-worthy comments in `src/api/*.js` — I left short inline
comments wherever a path is a guess (e.g. showtime search/filter, seat
availability, ticket validate/check-in).

## Structure

```
src/
  api/            axios instance + one module per backend resource
  context/        AuthContext (login state, JWT)
  components/     Navbar, Sidebar, DataTable, Modal, Alert,
                   ProtectedRoute, GenericCrudPage (reusable admin CRUD)
  pages/
    auth/         Login, Register
    customer/     Browse/search/filter movies, movie details + reviews,
                   booking flow (cinema → date → showtime → seats →
                   checkout → payment), ticket w/ QR + download,
                   booking history + cancel, profile + change password
    admin/        Dashboard, Users, Movies, Categories, Cinemas, Rooms,
                   Seats, Showtimes, Bookings, Payments, Reviews
    staff/        Bookings, Ticket search/QR-scan/validate/check-in,
                   Showtimes, Seat availability
```

## Roles

Routing is role-gated via `ProtectedRoute`:
- `CUSTOMER` → booking flow, my bookings, tickets, profile
- `ADMIN` → `/admin/*` (all management screens)
- `STAFF` → `/staff/*` (bookings, ticket scan/validate/check-in, showtimes, seats)

The role comes back from your backend on login/profile fetch as `user.role`.
If your backend uses different role names, update the `roles={[...]}` arrays
in `App.jsx` and the checks in `Navbar.jsx` / `AuthContext.jsx`.

## Notes

- QR scanning (staff) uses `html5-qrcode` and requires camera permission in
  the browser (works over `https://` or `localhost`).
- Ticket QR codes are rendered with `qrcode.react` from the ticket code
  returned by your booking API — no external QR service needed.
- Styling is plain CSS in `src/index.css` (dark cinema theme), no framework
  dependency.
