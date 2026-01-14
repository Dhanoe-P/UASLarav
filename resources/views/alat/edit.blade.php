<h1>Edit Alat</h1>

<form action="/alat/{{ $alat->id }}" method="POST">
@csrf
@method('PUT')
<input name="nama_alat" value="{{ $alat->nama_alat }}"><br>
<input name="merk" value="{{ $alat->merk }}"><br>
<input name="nomor_seri" value="{{ $alat->nomor_seri }}"><br>
<input name="tahun" value="{{ $alat->tahun }}"><br>
<button>Update</button>
</form>
