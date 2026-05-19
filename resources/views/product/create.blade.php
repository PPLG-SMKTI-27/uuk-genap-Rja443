<h1>Tambah Task</h1>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('product.store') }}">
@csrf

@error('title')
<div style="color:red">{{ $message }}</div>
@enderror

<input name="product_name" value="{{ old('product_name') }}" placeholder="nama product">

<select name="category_id">
@foreach($categories as $category)
<option value="{{ $category->id }}">
    {{ $category->category_name }}
</option>
@endforeach
</select>

<input name="price" value="{{ old('price') }}" placeholder="harga">

<input name="stock" value="{{ old('stock') }}" placeholder="stok">

<input name="unit" value="{{ old('unit') }}" placeholder="unit">


<a>kembail</a>

<button type="submit">Simpan</button>

</form> 