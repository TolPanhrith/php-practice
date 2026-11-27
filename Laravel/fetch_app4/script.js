let tableData = document.getElementById("tableData");
let modal = document.getElementById("modal");
let close = document.getElementById("close");
let form = document.getElementById("form");
let searchInput = document.getElementById("searchInput");



function closeModal() {
  modal.style.display = "none";
}

function showModal() {
  modal.style.display = "flex";
}
async function editProduct(id) {
  try {
    const res = await axios.get(`http://127.0.0.1:8000/api/products/${id}`);
    const product = res.data.data;
    document.getElementById("product_id").value = product.id;
    document.getElementById("name").value = product.name;
    document.getElementById("price").value = product.price;
    document.getElementById("stock").value = product.stock;
    document.getElementById("description").value = product.description ?? "";

    showModal();
  } catch (error) {
    console.log(error);
    alert(error.response?.data?.message || "Failed to get product!");
  }
}

async function getData() {
  try {
    const res = await fetch("http://127.0.0.1:8000/api/products");
    
    const data = await res.json();
    const result = data.data;
    console.log(result);
    let html = "";
    result.forEach((product) => {
      html += `
                <tr>
                    <td>${product.id}</td>
                    <td>${product.name}</td>
                    <td>${product.price}</td>
                    <td>${product.stock}</td>
                    <td>

                        ${
                          product.images?.[0]?.image
                            ? `<img src="http://127.0.0.1:8000/storage/${product.images[0].image}" alt="${product.name}" width="100">`
                            : "No Image"
                        }
                    </td>
                    <td>${product.description ?? ""}</td>
                    <td>
                        <button onclick="editProduct(${product.id})">Update</button>
                        <button onclick="deleteProduct(${product.id})">Delete</button>
                    </td>
                </tr>
            `;
    });
    tableData.innerHTML = html;
  } catch (error) {
    console.log(error);
    alert("Failed to load products!");
  }
}

async function deleteProduct(id) {
  try {
    const res = await axios.delete(`http://127.0.0.1:8000/api/products/${id}`);

    console.log(res.data);
    alert(res.data.message);

    getData();
  } catch (error) {
    console.log(error);
    alert(error.response?.data?.message || "Failed to Delete product!");
  }
}

searchInput.addEventListener("input", function () {
  let searchText = searchInput.value.toLowerCase();

  let rows = tableData.getElementsByTagName("tr");

  for (let row of rows) {
    let name = row.cells[1].textContent.toLowerCase();

    if (name.includes(searchText)) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  }
});

form.addEventListener("submit", async function (e) {
  e.preventDefault();
  const productId = document.getElementById("product_id").value;
  const product = new FormData();
  product.append("name", document.getElementById("name").value);
  product.append("price", Number(document.getElementById("price").value));
  product.append("stock", Number(document.getElementById("stock").value));
  product.append("description", document.getElementById("description").value);

  const images = document.getElementById("images").files;
  for (let i = 0; i < images.length; i++) {
    product.append("images[]", images[i]);
  }

  try {
    let res;
    if (productId) {
      res = await axios.put(
        `http://127.0.0.1:8000/api/products/${productId}`,
        product,
      );
    } else {
      res = await axios.post("http://127.0.0.1:8000/api/products", product);
    }
    const data = res.data;
    console.log(data);
    alert(data.message);
    form.reset();
    document.getElementById("product_id").value = "";
    closeModal();
    getData();
  } catch (error) {
    console.log(error);
    alert(error.response?.data?.message || "Something went wrong!");
  }
});

getData();
