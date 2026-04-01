<x-app-layout>
    <div class="p-4">

        <h1 class="text-white text-2xl font-semibold">Daftar Peminjaman</h1>
    </div>

    <div class="p-4">
        <a href="{{route('p.create')}}" class="bg-green-500 w-25 h-26 rounded-lg text-white p-2"> tambah </a>
    </div>

<div class="p-4">
    <div class="">

        <table border="1" class="w-full border border-white text-white font-medium text-lg">
            <tr class="border border-white text-left">
                <th>no</th>
                <th>id alat</th>
                <th>nama peminjam</th>
                <th>tgl_peminjaman</th>
                <th>tgl_pengembalian</th>
                <th>kondisi</th>
                <th>status</th>
                <th>aksi</th>
                
            </tr>
            
            @foreach($dataPeminjaman as $dp)
            <tr class="border border-white text-left">
                <td>{{ $dp -> id }}</td>
                <td>{{ $dp -> alat-> nama_alat}}</td>
                <td>{{ $dp -> nama_peminjam}}</td>
                <td>{{ $dp -> tgl_pinjam}}</td>
                <td>{{ $dp -> tgl_kembali}}</td>
                <td>{{ $dp -> kondisi}}</td>
                <td>{{ $dp -> status}}</td>
                <td class="flex gap-4">
                    <a href="{{route('p.show', $dp -> id )}}" class="text-blue-500"> detail</a>
                    <a href="{{route('p.edit', $dp -> id )}}" class="text-yellow-500">edit</a>
                    <form action="{{route('p.destroy', $dp -> id)}} " method="POST">
                        @method ('DELETE')
                        @csrf
                        <button class="text-red-500">delete</button>
                    </form>
                    <button onclick="window.print()">print</button>
                </td>
                
            </tr>
            @endforeach
        </table>
    </div>
</div>
</x-app-layout>


