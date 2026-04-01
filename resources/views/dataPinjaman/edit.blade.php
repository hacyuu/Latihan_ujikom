<h1>EDIT DATA</h1>

<form action="{{route('p.update', $dp->id)}} " method="POST">
    @csrf
    @method('PUT')
     
    <input type="text" name="nama_peminjam" value="{{$dp -> nama_peminjam}}"><br><br>

     <select name="id_alat" >
         @foreach($alat as $a)
        <option value="{{$a->id}}" 
        {{ $dp->id_alat == $a -> id ? 'selected' : ''}}>
        {{ $a-> nama_alat}}
    </option>
        @endforeach
    </select><br><br>
   
    <input type="text" name="tgl_pinjam"  value="{{$dp -> tgl_pinjam}}"><br><br>
    <input type="text" name="tgl_kembali"  value="{{$dp -> tgl_kembali}}"><br><br>

    <select name="kondisi" >
        <option value="Baik" {{ $dp->kondisi == 'Baik' ? 'selected' : ''}}> Baik</option>
        <option value="Rusak" {{ $dp -> kondisi == 'Rusak' ? 'selected' : ''}}> Rusak</option>
    </select><br><br>
   
    <select name="status" name="status" value="{{$dp -> status}} ">
        <option value="belum_kembali" {{ $dp->status == 'belum_kembali' ? 'selected' : '' }}>
            Belum kembali
        </option>
        <option value="selesai" {{ $dp->status == 'selesai' ? 'selected' : ''}}>
            Selesai
        </option>
      
    </select><br><br>

    <a href="{{route('p.index')}}">kembali</a>

    <button type="submit">Update</button>

</form>