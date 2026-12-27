const URL_API = "api/kategori_darurat.php";
const daftar = document.querySelector("#daftar");
const status = document.querySelector("#status");
const kolomToken = document.querySelector("#token");

function bacaToken() {
  return sessionStorage.getItem("token") ?? "";
}

async function muatKategori() {
  const res = await fetch(URL_API, {
    headers: { Authorization: `Bearer ${bacaToken()}` },
  });
  const hasil = await res.json();
  if (!res.ok) throw new Error(hasil.error || "Gagal memuat");

  daftar.replaceChildren(...hasil.data.map((item) => {
    const li = document.createElement("li");
    li.textContent = `${item.nama_kategori} (${item.ikon}) — ${item.deskripsi}`;
    return li;
  }));
  status.textContent = "Data kategori dimuat";
}

document.querySelector("#pakai").addEventListener("click", () => {
  sessionStorage.setItem("token", kolomToken.value.trim());
  kolomToken.value = "";
  muatKategori().catch((e) => { status.textContent = `Gagal: ${e.message}`; });
});

muatKategori().catch((e) => { status.textContent = `Gagal: ${e.message}`; });