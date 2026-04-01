<h1>EDIT DATA</h1>

<form action="{{route('alat.update', $alat->id)}} " method="POST">
    @csrf
    @method('PUT')
     
    <input type="text" name="nama_alat" value="{{$alat -> nama_alat}}"><br><br>

     <select name="kategori_id" value="{{$alat -> kategori_id}} ">
         @foreach($kategori as $k)
        <option value="{{$k->id}}" 
        {{ $alat->kategori_id == $k -> id ? 'selected' : ''}}>
        {{ $k-> nama_kategori}}
    </option>
        @endforeach
    </select><br><br>
   
    <input type="text" name="deskripsi"  value="{{$alat -> deskripsi}}"><br><br>

    <select name="kondisi" >
        <option value="Baik" {{ $alat-> kondisi == 'Baik' ? 'selected' : ''}}> Baik</option>
        <option value="Rusak" {{ $alat -> kondisi == 'Rusak' ? 'selected' : ''}}> Rusak</option>
    </select><br><br>
   
    <select name="status" name="status" value="{{$alat -> status}} ">
        <option value="Tersedia " {{ $alat->status == 'Tersedia' ? 'selected' : '' }}>
            Tersedia
        </option>
        <option value="Dipinjam" {{ $alat->status == 'Dipinjam' ? 'seleceted' : ''}}>
            Dipinjam
        </option>
      
    </select><br><br>

    <a href="{{route('alat.index')}}">kembali</a>

    <button type="submit">Update</button>

</form>