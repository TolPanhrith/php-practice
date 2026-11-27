import GenericCrudPage from "../../components/GenericCrudPage";
import cinemaApi from "../../api/cinemaApi";

export default function CinemaManagement() {
  return (
    <GenericCrudPage
      title="Cinemas"
      api={cinemaApi}
      columns={[
        { key: "id", label: "ID" },
        { key: "name", label: "Name" },
        { key: "address", label: "Address" },
        { key: "phone", label: "Phone" },
      ]}
      fields={[
        { name: "name", label: "Name", required: true },
        { name: "address", label: "Address", required: true },
        { name: "phone", label: "Phone" },
      ]}
      emptyForm={{ name: "", address: "", phone: "" }}
    />
  );
}
