<h1>EDIT DATA</h1>


<div class="p-4">
    <form action="{{route('kategori.update', $kategori -> id)}}" method="POST">
        @method('PUT')
        @csrf
 
    <div class="p-4">

        <label for=""> Nama kategori</label>
        <input type="text" name="nama_kategori" value="{{$kategori -> nama_kategori}}" >

    </div>
 
    <br>
        <div class="flex gap-4 ">
            <!-- <form action="{{route('kategori.index')}}" method="post">

                <button>Kembali</button>
            </form> -->

            <button type="submit"> simpan </button>

        </div>

    </form>
</div>