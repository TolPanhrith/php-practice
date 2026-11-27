import { useEffect, useState } from "react";
import GenericCrudPage from "../../components/GenericCrudPage";
import seatApi from "../../api/seatApi";
import roomApi from "../../api/roomApi";

export default function SeatManagement() {
  const [roomOptions, setRoomOptions] = useState([]);

  useEffect(() => {
    roomApi.getAll().then((res) => {
      const rooms = res.data.data || res.data || [];
      setRoomOptions(rooms.map((r) => ({ value: r.id, label: r.name })));
    });
  }, []);

  return (
    <GenericCrudPage
      title="Seats"
      api={seatApi}
      columns={[
        { key: "id", label: "ID" },
        { key: "roomName", label: "Room", render: (row) => row.room?.name || row.roomName },
        { key: "row", label: "Row" },
        { key: "number", label: "Number" },
        { key: "type", label: "Type" },
        { key: "price", label: "Price" },
      ]}
      fields={[
        { name: "roomId", label: "Room", type: "select", options: roomOptions, required: true },
        { name: "row", label: "Row (e.g. A)", required: true },
        { name: "number", label: "Seat Number", type: "number", required: true },
        {
          name: "type",
          label: "Type",
          type: "select",
          options: [
            { value: "STANDARD", label: "Standard" },
            { value: "VIP", label: "VIP" },
            { value: "COUPLE", label: "Couple" },
          ],
        },
        { name: "price", label: "Price", type: "number", required: true },
      ]}
      emptyForm={{ roomId: "", row: "", number: 1, type: "STANDARD", price: 5 }}
    />
  );
}
