<h1>pelanggan tambah</h1>


<form action="{{route('pelanggan.store')}}" method="post">
@csrf

<input type="text" name="nama_pelanggan" placeholder="nama_pelanggan">
<input type="text" name="umur" placeholder="umur">

<button type="submit"> simpan</button>

</form>