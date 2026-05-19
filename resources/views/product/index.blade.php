<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Absensi Siswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif
        

        <form method="GET"  class="flex gap-2">
                <input type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="cari barang"
                    class="border-4 border-black px-3 py-2">

                <button class="bg-black text-white px-4 font-bold hover:bg-white hover:text-black">
                    SEARCH
                </button>
        </form>


            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between mb-4">
                    <a href="{{ route('product.create') }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded">
                        Tambah barang
                    </a>                 
                        
                </div> 
            </div>
            
            <div>
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">kategori</th>
                            <th class="border p-2">harga</th>
                            <th class="border p-2">stock</th>
                            <th class="border p-2">unit</th>
                            <th class="border p-2">aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                
                                <td class="border p-2 text-white">{{ $product->product_name }}</td>
                                <td class="border p-2 text-white">{{ $product->categories->category_name}}</td>
                                <td class="border p-2 text-white">{{ $product->price }}</td>
                                <td class="border p-2 text-white">{{ $product->stock }}</td>
                                <td class="border p-2 text-white">{{ $product->unit }}</td>
                                <td class="border p-2 text-white">
                                    <a href="{{ route('product.edit', $product->id) }}"
                                        class="text-blue-600">
                                        Edit
                                    </a>

                                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Hapus quest ini?')">
                                                HAPUS
                                            </button>
                                        </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border p-4 text-center">
                                    Data absensi belum ada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
               </table>

               
            </div>

        </div>
    </div>
</x-app-layout>