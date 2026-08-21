<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
</head>
<body>

<h2>Data Pelanggan</h2>

<a href="/pelanggan/create">Tambah</a>

@if(session('success'))
<div>
    {{ session('success') }}
</div>
@endif

<table border="1">
    <thead>
<tr>
    <th>No</th>
    <th>Nama Lengkap</th>
    <th>Jenis Kelamin</th>
    <th>No HP</th>
    <th>Email</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($result as $item)
<tr>

    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->nama_lengkap }}</td>
    <td>{{ $item->jenis_kelamin }}</td>
    <td>{{ $item->nomor_hp }}</td>
    <td>{{ $item->alamat_email }}</td>

    <td>
        <img src="{{ asset('storage/pelanggan/'.$item->foto_pelanggan) }}"
             width="80">
    </td>

    <td>
        Edit | Hapus
    </td>

</tr>
@endforeach
</tbody>
</table>

</body>
</html>