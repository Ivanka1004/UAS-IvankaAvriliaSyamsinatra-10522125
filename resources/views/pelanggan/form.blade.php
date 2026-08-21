<!DOCTYPE html>
<html>
<head>
    <title>Form Pelanggan</title>
</head>
<body>

<h2>Form Pelanggan</h2>

@if(isset($result))

<form action="{{ route('pelanggan.update', $result->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

@else

<form action="/pelanggan/create"
      method="POST"
      enctype="multipart/form-data">

    @csrf

@endif

    <p>
        Nama Lengkap<br>
        <input type="text"
               name="nama_lengkap"
               value="{{ isset($result) ? $result->nama_lengkap : '' }}">
    </p>

    <p>
        Jenis Kelamin<br>
        <select name="jenis_kelamin">
            <option value="Laki-laki"
                {{ isset($result) && $result->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                Laki-laki
            </option>

            <option value="Perempuan"
                {{ isset($result) && $result->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select>
    </p>

    <p>
        Nomor HP<br>
        <input type="text"
               name="nomor_hp"
               value="{{ isset($result) ? $result->nomor_hp : '' }}">
    </p>

    <p>
        Email<br>
        <input type="email"
               name="alamat_email"
               value="{{ isset($result) ? $result->alamat_email : '' }}">
    </p>

    <p>
        Foto Pelanggan<br>
        <input type="file" name="foto_pelanggan">
    </p>

    @if(isset($result) && $result->foto_pelanggan)
        <img src="{{ asset('storage/pelanggan/'.$result->foto_pelanggan) }}"
             width="100">
        <br><br>
    @endif

    <button type="submit">Simpan</button>

</form>

</body>
</html>