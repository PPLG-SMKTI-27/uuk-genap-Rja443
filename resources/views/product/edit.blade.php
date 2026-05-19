<h1>Edit barang</h1>

<form method="POST" action="{{ route('product.update', $product->id) }}">
@csrf
@method('PATCH')

<input
    name="title"
    value="{{ $product->product_name }}"
    placeholder="nama produk"
/>

<select name="category_id">
@foreach($categories as $category)
    <option value="{{ $category->id }}"
        {{ $task->category_id == $category->id ? 'selected' : '' }}>
        {{ $category->category_name }}
    </option>
@endforeach
</select>



<button>Update</button>

</form>