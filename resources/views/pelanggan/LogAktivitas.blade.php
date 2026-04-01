<h1>LOG PELANGGAN</h1>

@foreach ($Lp as $lp)
<p>aksi: {{$lp -> aksi}}</p>
<p>deskripsi: {{ $lp -> deskripsi}}</p>
<p>waktu: {{ $lp -> created_at}}</p>
@endforeach