<h1>tambah data</h1>

<form action="{{route('alat.store')}}" method="POST">
    @csrf

    <input type="text" name="nama_alat" placeholder="nama_alat"><br><br>
    <select name="kategori_id" id=""><option value=""> pilih kategori</option> 
        @foreach($kategori as $k)

        <option value="{{$k->id}}">{{ $k-> nama_kategori}}</option>
        @endforeach
    </select><br><br>

    <input type="text" name="deskripsi" placeholder="deskripsi"><br><br>

    <select name="kondisi" >
        <option value="">pilih kondisi</option>
        <option value="Baik">Baik</option>
        <option value="Rusak">Rusak</option>
    </select>
     
    <select name="status" id=""><option value=""> pilih status</option>
        <option value="Tersedia">Tersedia</option>
        <option value="Dipinjam">Dipinjam</option>
    </select><br><br>


     <a href="{{route('alat.index')}}">kembali</a>

    <button type="submit">simpan</button>
     


</form>