<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
</head>
<body>

<h2>Data Kategori</h2>

<a href="/kategori/create">Tambah</a>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($result as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->nama_kategori }}</td>

            <td>

                <a href="{{ route('kategori.edit', $item->id) }}">
                    Edit
                </a>

                <form action="{{ route('kategori.destroy', $item->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>
        @endforeach
    </tbody>

</table>

</body>
</html>