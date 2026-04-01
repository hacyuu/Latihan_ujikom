<x-app-layout>
<div class="p-4">

    
<div class="text-white text-2xl font-semibold ">    
    <h1>
        DATA KATEGORI
    </h1>
</div>

<div class="py-2 pl-4">

<div class="bg-green-500 text-white rounded-lg w-24 h-26  text-center text-lg p-2">
    <a href="{{route('kategori.create')}}">tambah</a>
</div>
</div>

<div class="p-4">
    <Table class="border border-white text-white text-lg font-medium w-[400px]">
        <tr class="border border-white text-left">
            <th>
                no
            </th>
            <th>
                Nama Kategori
            </th>
            <th class="text-center">
                Aksi
            </th>
        </tr>
        
        @foreach($kategori as $K)
        <tr class="border border-white text-left">
            <td>
                {{ $K -> id}}
            </td>
            <td>
                {{ $K -> nama_kategori}}
            </td>
            <td class="flex gap-5  ">
                <a href="{{route('kategori.show', $K -> id)}}" class="text-blue-500 ">show</a>
                <a href="{{route('kategori.edit', $K -> id)}}" class="text-yellow-500">edit</a>
                
                <form action="{{route('kategori.destroy', $K -> id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500"> delete</button>
                </form>
            </td>
        </tr>
        
        @endforeach
    </Table>
</div>

</div>

</x-app-layout>
