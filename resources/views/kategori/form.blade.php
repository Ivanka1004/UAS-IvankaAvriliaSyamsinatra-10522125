<!DOCTYPE html>
<html>
<head>
    <title>Form Kategori</title>
</head>
<body>

<h2>Form Kategori</h2>

<form method="POST"
      action="{{ isset($result) ? '/kategori/'.$result->id : '/kategori/create' }}">

    @csrf

    @if(isset($result))
        @method('PUT')
    @endif

    <label>Nama Kategori</label>
    <br>

    <input type="text"
           name="nama_kategori"
           value="{{ $result->nama_kategori ?? '' }}">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>