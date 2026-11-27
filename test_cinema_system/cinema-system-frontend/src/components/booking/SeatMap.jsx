const SeatMap = ({ seats, selectedIds, onToggle }) => {
  const rows = [...new Set(seats.map((s) => s.row))].sort();

  const seatStatusClasses = (seat, isSelected) => {
    if (seat.status === "booked") {
      return "cursor-not-allowed bg-slate-200 text-slate-400";
    }
    if (isSelected) {
      return "bg-indigo-600 text-white shadow";
    }
    return "bg-white text-slate-600 ring-1 ring-slate-300 hover:ring-indigo-400 hover:text-indigo-600";
  };

  return (
    <div>
      <div className="mb-6 flex justify-center">
        <div className="h-2 w-3/4 rounded-full bg-slate-300" />
      </div>
      <p className="mb-6 text-center text-xs font-semibold uppercase tracking-wide text-slate-400">
        Screen this way
      </p>

      <div className="space-y-2">
        {rows.map((row) => (
          <div key={row} className="flex items-center justify-center gap-2">
            <span className="w-4 text-xs font-semibold text-slate-400">{row}</span>
            <div className="flex flex-wrap gap-2">
              {seats
                .filter((s) => s.row === row)
                .sort((a, b) => a.number - b.number)
                .map((seat) => {
                  const isSelected = selectedIds.includes(seat.id);
                  return (
                    <button
                      key={seat.id}
                      type="button"
                      disabled={seat.status === "booked"}
                      onClick={() => onToggle(seat)}
                      className={`flex h-8 w-8 items-center justify-center rounded-md text-[11px] font-semibold transition ${seatStatusClasses(
                        seat,
                        isSelected
                      )}`}
                    >
                      {seat.number}
                    </button>
                  );
                })}
            </div>
          </div>
        ))}
      </div>

      <div className="mt-8 flex flex-wrap items-center justify-center gap-6 text-xs text-slate-500">
        <span className="flex items-center gap-2">
          <span className="h-4 w-4 rounded ring-1 ring-slate-300 bg-white" /> Available
        </span>
        <span className="flex items-center gap-2">
          <span className="h-4 w-4 rounded bg-indigo-600" /> Selected
        </span>
        <span className="flex items-center gap-2">
          <span className="h-4 w-4 rounded bg-slate-200" /> Booked
        </span>
      </div>
    </div>
  );
};

export default SeatMap;
