<h1>Tambah Alat</h1>

<form action="/alat" method="POST">
@csrf
<input name="nama_alat" placeholder="Nama Alat"><br>
<input name="merk" placeholder="Merk"><br>
<input name="nomor_seri" placeholder="Nomor Seri"><br>
<input name="tahun" placeholder="Tahun"><br>
<button>Simpan</button>
</form>
