<h1>TAMBAH DATA</h1>

<form action="{{route('kategori.store')}}" method="POST">

<label for="">Nama Kategori</label> <br><br>
<input type="text" name="nama_kategori"><br><br>

<div class="flex gap-4">

<a href="{{ route('kategori.index') }}">Kembali</a>

    
    <button type="submit">simpan</button>
</div>
</form>