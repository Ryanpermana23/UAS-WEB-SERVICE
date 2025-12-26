const api = "http://localhost/api-perpustakaan/books/";
const tbody = document.getElementById("data-buku");
const form = document.getElementById("formBuku");

function loadData() {
  tbody.innerHTML = "";
  fetch(api)
    .then(res => res.json())
    .then(result => {
      result.data.forEach(buku => {
        tbody.innerHTML += `
          <tr>
            <td>${buku.judul}</td>
            <td>${buku.penulis}</td>
            <td>${buku.stok}</td>
            <td>
              <button class="action-btn btn-edit"
                onclick="editData(${buku.id},'${buku.judul}','${buku.penulis}',${buku.stok})">
                Edit
              </button>
              <button class="action-btn btn-delete"
                onclick="hapusData(${buku.id})">
                Hapus
              </button>
            </td>
          </tr>`;
      });
    });
}

form.addEventListener("submit", function(e) {
  e.preventDefault();

  const id = document.getElementById("id").value;
  const data = {
    judul: judul.value,
    penulis: penulis.value,
    kategori_id: 1,
    stok: stok.value
  };

  if (id === "") {
    // CREATE
    fetch(api, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    }).then(() => {
      form.reset();
      loadData();
    });
  } else {
    // UPDATE
    fetch(api + "update.php", {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id, ...data })
    }).then(() => {
      form.reset();
      document.getElementById("id").value = "";
      loadData();
    });
  }
});

function editData(id, judul, penulis, stok) {
  document.getElementById("id").value = id;
  document.getElementById("judul").value = judul;
  document.getElementById("penulis").value = penulis;
  document.getElementById("stok").value = stok;
}

function hapusData(id) {
  if (confirm("Yakin hapus data?")) {
    fetch(api + "delete.php?id=" + id)
      .then(() => loadData());
  }
}

loadData();
