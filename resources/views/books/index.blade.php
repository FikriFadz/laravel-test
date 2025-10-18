<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library - Book List</title>
  @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans">

  <nav class="bg-indigo-600 text-white p-4">
    <div class="container mx-auto flex justify-between">
      <h1 class="text-lg font-semibold">📚 Library Management</h1>
      <a href="{{ url('/books/create') }}" class="bg-white text-indigo-600 px-4 py-2 rounded shadow hover:bg-indigo-50">Add Book</a>
    </div>
  </nav>

  <div class="container mx-auto mt-8 bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">All Books</h2>

    <table class="min-w-full border border-gray-200 rounded-lg">
      <thead class="bg-indigo-100">
        <tr>
          <th class="py-2 px-4 border-b">#</th>
          <th class="py-2 px-4 border-b text-left">Title</th>
          <th class="py-2 px-4 border-b text-left">Author</th>
          <th class="py-2 px-4 border-b text-left">Published</th>
          <th class="py-2 px-4 border-b">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($books as $book)
          <tr class="hover:bg-gray-50">
            <td class="py-2 px-4 border-b text-center">{{ $book->id }}</td>
            <td class="py-2 px-4 border-b">{{ $book->title }}</td>
            <td class="py-2 px-4 border-b">{{ $book->author }}</td>
            <td class="py-2 px-4 border-b">{{ $book->published_year }}</td>
            <td class="py-2 px-4 border-b text-center">
              <a href="{{ route('books.edit', $book) }}" class="text-blue-600 hover:underline">Edit</a> |
              <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button class="text-red-600 hover:underline" onclick="return confirm('Delete this book?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

</body>
</html>
