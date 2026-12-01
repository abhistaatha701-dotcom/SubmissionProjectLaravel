<!DOCTYPE html>
<html>
<head>
    <title>Ubah Jurusan</title>
</head>
<body>

    <h1>Ubah Data Jurusan</h1>
    <form action="{{ route('jurusan.update', $jurusan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div style="margin-bottom: 10px;">
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode"
                value="{{ old('kode', $jurusan->kode) }}">
            @error('kode')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama"
                value="{{ old('nama', $jurusan->nama) }}">
            @error('nama')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Jenjang Pendidikan</label><br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
                <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
            </select>
            @error('jenjang')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Akreditasi</label><br>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                <option value="Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
            </select>
            @error('akreditasi')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4" cols="30">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
            @error('keterangan')
                <span style="color:red">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>

    </form>

</body>
</html>
