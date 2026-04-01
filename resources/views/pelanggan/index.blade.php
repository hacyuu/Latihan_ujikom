<h1>DATA PELANGGAN</h1>

<div>
    <a href="{{route('pelanggan.create')}}">tambah</a>
</div>
<div>
    <div>
        <table border="1">
            <tr>
                <th>
                    nama_pelanggan
                </th>
                <th>
                    umur
                </th>
                <th>aksi</th>
            </tr>
@foreach($pelanggan as $p)
            <tr>
                <td>{{$p -> nama_pelanggan}}</td>
                <td>{{$p -> umur}}</td>
                <td>
                    <a href="{{route('pelanggan.edit', $p->id )}}">edit</a>
                    <a href="{{route('pelanggan.show', $p->id )}}">show</a>

                    <form action="{{route('pelanggan.destroy', $p->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button> hapus </button>
                    </form>

                    <button onclick="window.print()">print</button>
                </td>

            </tr>

            @endforeach
        </table>
    </div>
</div>