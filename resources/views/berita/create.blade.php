<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>
</head>
<body>

    <h2>Form Tambah Berita</h2>

    <form action="/berita" method="POST">
        @csrf

        <p>
            Judul Berita <br>
            <input type="text" name="judul_berita">
        </p>

        <p>
            Isi Berita <br>
            <textarea name="isi_berita" rows="5" cols="40"></textarea>
        </p>

        <p>
            Kategori Berita <br>
            <select name="kategori_berita">
                <option value="">-- Pilih Kategori --</option>
                <option value="Politik">Politik</option>
                <option value="Ekonomi">Ekonomi</option>
                <option value="Olahraga">Olahraga</option>
                <option value="Teknologi">Teknologi</option>
                <option value="Pendidikan">Pendidikan</option>
            </select>
        </p>

        <button type="submit">Simpan</button>
        <a href="/berita">Kembali</a>

    </form>

</body>
</html>
