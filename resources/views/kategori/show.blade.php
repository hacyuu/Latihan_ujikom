<x-app-layout>

    <div class="text-white text-2xl p-4 font-semibold">
        <h1>DETAIL KATEGORI</h1>

    </div>
    
<div class="p-4">
    <div class="bg-white w-60 align-center p-4 rounded-lg font-semibold">
        <div>
            <h3 class="font-bold">Detail</h3>
        </div>
        <p>Nama Kategori: {{ $kategori -> nama_kategori}}</p>
       
    </div>
    <div class="py-4">
     <a href="{{route('kategori.    index')}}" class="bg-blue-500 text-white w-24 h-24 p-2 rounded-lg">kembali</a>
    </div> 
</div> 
    
</x-app-layout>