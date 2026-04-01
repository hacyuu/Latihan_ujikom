<x-app-layout>
    <div class="p-4">

        <h1 class="text-white text-2xl font-semibold">Daftar Alat</h1>
    </div>

    <div class="p-4">
        <a href="{{route('alat.create')}}" class="bg-green-500 w-25 h-26 rounded-lg text-white p-2"> tambah </a>
    </div>

<div class="p-4">
    <div class="">

        <table border="1" class="w-full border border-white text-white font-medium text-lg">
            <tr class="border border-white text-left">
                <th>no</th>
                <th>nama alat</th>
                <th>kategori</th>
                <th>deskripsi</th>
                <th>kondisi</th>
                <th>status</th>
                <th>aksi</th>
                
            </tr>
            
            @foreach($alats as $a)
            <tr class="border border-white text-left">
                <td>{{ $a -> id }}</td>
                <td>{{ $a -> nama_alat}}</td>
                <td>{{ $a -> kategori-> nama_kategori}}</td>
                <td>{{ $a -> deskripsi}}</td>
                <td>{{ $a -> kondisi}}</td>
                <td>{{ $a -> status}}</td>
                <td class="flex gap-4">
                    <a href="{{route('alat.show', $a -> id )}}" class="text-blue-500"> detail</a>
                    <a href="{{route('alat.edit', $a -> id )}}" class="text-yellow-500">edit</a>
                    <form action="{{route('alat.destroy', $a -> id)}} " method="POST">
                        @method ('DELETE')
                        @csrf
                        <button class="text-red-500">delete</button>
                    </form>
                </td>
                
            </tr>
            @endforeach
        </table>
    </div>
</div>
</x-app-layout>