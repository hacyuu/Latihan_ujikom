<h1>tambah data</h1>

<form action="{{route('p.store')}}" method="POST">
    @csrf

    <input type="text" name="nama_peminjam" placeholder="nama_peminjam"><br><br>
    <select name="id_alat" id=""><option value=""> pilih alat</option> 
        @foreach($alat as $a)

        <option value="{{$a->id}}">{{ $a-> nama_alat}}</option>
        @endforeach
    </select><br><br>

    <input type="date" name="tgl_pinjam" placeholder="tgl_pinjam"><br><br>
    <input type="date" name="tgl_kembali" placeholder="tgl_kembali"><br><br>

    <select name="kondisi" >
        <option value="">pilih kondisi</option>
        <option value="Baik">Baik</option>
        <option value="Rusak">Rusak</option>
    </select><br><br>
     
    <select name="status" id=""><option value=""> pilih status</option>
        <option value="Belum_kembali">Belum Kembali</option>
        <option value="Selesai">Selesai</option>
    </select><br><br>


     <a href="{{route('alat.index')}}">kembali</a>

    <button type="submit">simpan</button>
     


</form>