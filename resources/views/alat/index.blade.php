<h1>Data Alat</h1>
<a href="/alat/create">Tambah Data</a>

<table border="1">
@foreach($alat as $a)
<tr>
  <td>{{ $a->nama_alat }}</td>
  <td>{{ $a->merk }}</td>
  <td>{{ $a->nomor_seri }}</td>
  <td>{{ $a->tahun }}</td>
  <td>
    <a href="/alat/{{ $a->id }}/edit">Edit</a>
    <form action="/alat/{{ $a->id }}" method="POST">
      @csrf
      @method('DELETE')
      <button>Hapus</button>
    </form>
  </td>
</tr>
@endforeach
</table>
