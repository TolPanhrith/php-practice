import { useEffect, useState } from "react";
import GenericCrudPage from "../../components/GenericCrudPage";
import movieApi from "../../api/movieApi";
import categoryApi from "../../api/categoryApi";

export default function MovieManagement() {
  const [categoryOptions, setCategoryOptions] = useState([]);

  useEffect(() => {
    categoryApi.getAll().then((res) => {
      const cats = res.data.data || res.data || [];
      setCategoryOptions(cats.map((c) => ({ value: c.id, label: c.name })));
    });
  }, []);

  return (
    <GenericCrudPage
      title="Movies"
      api={movieApi}
      columns={[
        { key: "id", label: "ID" },
        {
          key: "poster",
          label: "Poster",
          render: (row) => (
            <img
              src={row.posterUrl || "https://placehold.co/60x84?text=N/A"}
              alt={row.title}
              className="table-thumb"
            />
          ),
        },
        { key: "title", label: "Title" },
        { key: "categoryName", label: "Category", render: (row) => row.category?.name || row.categoryName },
        { key: "durationMinutes", label: "Duration (min)" },
        { key: "status", label: "Status" },
      ]}
      fields={[
        { name: "title", label: "Title", required: true },
        { name: "description", label: "Description", type: "textarea" },
        { name: "categoryId", label: "Category", type: "select", options: categoryOptions, required: true },
        { name: "durationMinutes", label: "Duration (minutes)", type: "number", required: true },
        { name: "releaseDate", label: "Release Date", type: "date" },
        { name: "posterUrl", label: "Poster URL" },
        { name: "trailerUrl", label: "Trailer URL (embed link)" },
        {
          name: "status",
          label: "Status",
          type: "select",
          options: [
            { value: "NOW_SHOWING", label: "Now Showing" },
            { value: "COMING_SOON", label: "Coming Soon" },
            { value: "ENDED", label: "Ended" },
          ],
          required: true,
        },
      ]}
      emptyForm={{
        title: "",
        description: "",
        categoryId: "",
        durationMinutes: 90,
        releaseDate: "",
        posterUrl: "",
        trailerUrl: "",
        status: "NOW_SHOWING",
      }}
    />
  );
}
