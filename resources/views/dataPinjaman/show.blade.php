<x-app-layout>

    <div class="text-white text-2xl p-4 font-semibold">
        <h1>detail Pinjaman</h1>

    </div>
    
<div>
    <div class="bg-white w-60 align-center p-4 rounded-lg">
        <div>
            <h3 class="font-bold">detail</h3>
        </div>
        <p>alat : {{ $dp -> alat-> nama_alat}}</p>
        <p>nama peminjam: {{ $dp -> nama_peminjam}}</p>
        <p>tgl_pinjam: {{ $dp -> tgl_pinjam }}</p>
        <p>tgl_kembali: {{ $dp -> tgl_kembali }}</p>
        <p>Kondisi : {{ $dp -> kondisi}}</p>
        <p>Status : {{ $dp -> status}}</p>
    </div>
    <div class="py-4">
     <a href="{{route('alat.index')}}" class="bg-blue-500 text-white w-24 h-24 p-2 rounded-lg">kembali</a>
    </div> 
</div> 
    
</x-app-layout>