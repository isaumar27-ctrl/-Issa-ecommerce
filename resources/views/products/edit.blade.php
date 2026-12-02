<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
</head>
<body>
<h1>Edit Product</h1>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">

    @csrf
@method('PUT')

<div>
<label>Product Name:</label>
<input type="text" name="name" value="{{ $product->name }}" required>
</div>

<div>
<label>Description:</label>
<textarea name="description" required>{{ $product->description }}</textarea>
</div>

<div>
<label>Price:</label>
<input type="number" name="price" step="0.01" value="{{ $product->price }}" required>
</div>

<div>
<label>Stock:</label>
<input type="number" name="stock" value="{{ $product->stock }}" required>
</div>
<div>
    <label for="image">Product Image</label>
    <input type="file" name="image" id="image">
</div>
<div>
<label>Status:</label>
<select name="status" required>
<option value="draft" {{ $product->status == 'draft' ? 'selected' : '' }}>Draft</option>

<option value="published" {{ $product->status == 'published' ? 'selected' : '' }}>Published</option>
</select>
</div>

<button type="submit">Update Product</button>

</form>

<a href="{{ route('products.index') }}">Back to Products</a>

</body>
</html>