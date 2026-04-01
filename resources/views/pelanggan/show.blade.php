<h1>SHOW</h1>

@foreach ($pelanggan as $pelanggan)
<p>nama: {{$pelanggan -> nama_pelanggan}}</p>
<p>umur: {{$pelanggan -> umur}}</p>
@endforeach

<a href="{{route('pelanggan.index')}}">kembali</a>