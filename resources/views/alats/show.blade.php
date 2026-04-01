<x-app-layout>

    <div class="text-white text-2xl p-4 font-semibold">
        <h1>detail alat</h1>

    </div>
    
<div>
    <div class="bg-white w-60 align-center p-4 rounded-lg">
        <div>
            <h3 class="font-bold">detail</h3>
        </div>
        <p>nama alat: {{ $alat -> nama_alat}}</p>
        <p>Kategori : {{ $alat -> kategori-> nama_kategori}}</p>
        <p>deskripsi: {{ $alat -> deskripsi }}</p>
        <p>Kondisi : {{ $alat -> kondisi}}</p>
        <p>Status : {{ $alat -> status}}</p>
    </div>
    <div class="py-4">
     <a href="{{route('alat.index')}}" class="bg-blue-500 text-white w-24 h-24 p-2 rounded-lg">kembali</a>
    </div> 
</div> 
    
</x-app-layout>