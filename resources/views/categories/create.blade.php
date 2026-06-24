<h1>Add Category</h1>

<form method="POST" action="{{ route('categories.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Category Name"><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <button type="submit">Save</button>
</form>