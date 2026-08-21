<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
</head>
<body>

<h2>Data Produk</h2>

<a href="/produk/create">Tambah</a>

<br><br>

<form method="GET" action="/produk">
    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari produk / kategori">
    <button type="submit">Cari</button>
</form>

<br>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Kategori Produk</th>
            <th>Nama Produk</th>
            <th>Stok</th>
            <th>Harga Produk</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    @foreach($result as $item)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>
                @if($item->foto_produk)
                    <img src="{{ asset('storage/produk/'.$item->foto_produk) }}" width="80">
                @endif
            </td>

            <td>
                {{ $item->kategori->nama_kategori ?? '-' }}
            </td>

            <td>{{ $item->nama_produk }}</td>

            <td>{{ $item->stok }}</td>

            <td>{{ $item->harga_produk }}</td>

            <td>

                <a href="{{ route('produk.edit', $item->id) }}">
                    Edit
                </a>

                <form action="{{ route('produk.destroy', $item->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <input type="submit" value="Hapus">

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

<br>

{{ $result->links() }}

</body>
</html>