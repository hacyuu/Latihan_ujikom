<h1>Edit</h1>

<form action="{{ route('pelanggan.update', $pelanggan->id )}}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_pelanggan" value="{{$pelanggan -> nama_pelanggan}}">
<input type="text" name="umur" value="{{$pelanggan -> umur}}">

<button type="submit"> simpan</button>
</form>