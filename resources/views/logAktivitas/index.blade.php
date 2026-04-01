<x-app-layout>

    <div class="p-4">

        <h1 class="text-white text-2xl font-semibold">Log Aktivitas</h1>
    </div>
         <div class="text-white">
           @foreach ($lg as $l)
           <p>
            {{$l->aksi}}
           </p>
           <p>

           {{$l->deskripsi}}
           </p>
           <p>
            {{$l->created_at}}
           </p>
           @endforeach
         </div>

 <button onclick="window.print()" class="text-white">print</button>
</x-app-layout>