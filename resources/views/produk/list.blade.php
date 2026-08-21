<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Data Produk</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row mb-3">

        <div class="col-lg-4">
            <form action="" method="GET" role="search">
                <div class="input-group">
                    <input
                        type="text"
                        class="form-control"
                        name="q"
                        placeholder="Cari"
                        value="{{ request('q') }}">
                </div>
            </form>
        </div>

        <div class="col-lg-8 text-end">
            <a href="{{ url('/produk/create') }}" class="btn btn-primary">
                Tambah
            </a>
        </div>

    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto Produk</th>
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
    <img src="{{ Storage::url('produk/' . $item->foto_produk) }}"
         alt="Foto"
         width="100px">
</td>
                <td>{{ $item->kategori_produk }}</td>
                <td>{{ $item->nama_produk }}</td>
                <td>{{ $item->stok }}</td>
                <td>{{ $item->harga_produk }}</td>

                <td>
    <a href="{{ route('produk.edit', $item->id) }}"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('produk.destroy', $item->id) }}"
          method="POST"
          style="display:inline">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin hapus data?')">
            Hapus
        </button>

    </form>
</td>
            </tr>
        @endforeach

        </tbody>

    </table>

    {{ $result->links() }}

</div>

</body>
</html>