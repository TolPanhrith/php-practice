import GenericCrudPage from "../../components/GenericCrudPage";
import categoryApi from "../../api/categoryApi";

export default function CategoryManagement() {
  return (
    <GenericCrudPage
      title="Movie Categories"
      api={categoryApi}
      columns={[
        { key: "id", label: "ID" },
        { key: "name", label: "Name" },
        { key: "description", label: "Description" },
      ]}
      fields={[
        { name: "name", label: "Name", required: true },
        { name: "description", label: "Description", type: "textarea" },
      ]}
      emptyForm={{ name: "", description: "" }}
    />
  );
}
