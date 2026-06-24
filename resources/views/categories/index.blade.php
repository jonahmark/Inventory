<h1>Categories</h1>

<a href="{{ route('categories.create') }}">+ Add Category</a>

<hr>

@foreach($categories as $category)
    <div style="margin-bottom: 10px;">
        <strong>{{ $category->name }}</strong><br>
        {{ $category->description }}

        <br><br>

        <a href="{{ route('categories.edit', $category->id) }}">Edit</a>

        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </div>

    <hr>
@endforeach