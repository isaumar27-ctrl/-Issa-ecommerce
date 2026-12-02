<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
</head>
<body> 

    @if (session('success'))
    <p> {{ session('success') }} </p>
    @endif

    <h1>Create New Product</h1>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div>
<label>Product Name:</label>
<input type="text" name="name" required>
</div>

<div>
<label>Description:</label>
<textarea name="description" required></textarea>
</div>

<div>
<label>Price:</label>
<input type="number" name="price" step="0.01" required>
</div>

<div>
<label>Stock:</label>
<input type="number" name="stock" required>
</div>

<div>
    <label for="image">Product Image</label>
    <input type="file" name="image" id="image">
</div>

<div>
    <label>Status:</label>
    <select name="status" required>
        <option value="draft">Draft</option>
        <option value="published">Published</option>
    </select>
</div>

<button type="submit">Create Product</button>

</form>

</body>
</html>