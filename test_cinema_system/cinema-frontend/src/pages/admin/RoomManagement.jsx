import { useEffect, useState } from "react";
import GenericCrudPage from "../../components/GenericCrudPage";
import roomApi from "../../api/roomApi";
import cinemaApi from "../../api/cinemaApi";

export default function RoomManagement() {
  const [cinemaOptions, setCinemaOptions] = useState([]);

  useEffect(() => {
    cinemaApi.getAll().then((res) => {
      const cinemas = res.data.data || res.data || [];
      setCinemaOptions(cinemas.map((c) => ({ value: c.id, label: c.name })));
    });
  }, []);

  return (
    <GenericCrudPage
      title="Cinema Rooms"
      api={roomApi}
      columns={[
        { key: "id", label: "ID" },
        { key: "name", label: "Room Name" },
        { key: "cinemaName", label: "Cinema", render: (row) => row.cinema?.name || row.cinemaName },
        { key: "capacity", label: "Capacity" },
        { key: "type", label: "Type" },
      ]}
      fields={[
        { name: "cinemaId", label: "Cinema", type: "select", options: cinemaOptions, required: true },
        { name: "name", label: "Room Name", required: true },
        { name: "capacity", label: "Capacity", type: "number", required: true },
        {
          name: "type",
          label: "Type",
          type: "select",
          options: [
            { value: "STANDARD", label: "Standard" },
            { value: "VIP", label: "VIP" },
            { value: "IMAX", label: "IMAX" },
          ],
        },
      ]}
      emptyForm={{ cinemaId: "", name: "", capacity: 60, type: "STANDARD" }}
    />
  );
}
