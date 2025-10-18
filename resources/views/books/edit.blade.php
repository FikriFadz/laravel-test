<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Book</title>
  @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

  <div class="container mx-auto mt-10 max-w-lg bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-indigo-600 mb-6">Edit Book</h2>

    <form action="{{ route('books.update', $book) }}" method="POST" class="space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label class="block text-gray-700 mb-1">Title</label>
        <input type="text" name="title" value="{{ $book->title }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Author</label>
        <input type="text" name="author" value="{{ $book->author }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
      </div>

      <div>
        <label class="block text-gray-700 mb-1">Published Year</label>
        <input type="number" name="published_year" value="{{ $book->published_year }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
      </div>

      <div class="flex justify-between items-center">
        <a href="{{ route('books.index') }}" class="text-gray-600 hover:underline">← Back</a>
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Update</button>
      </div>
    </form>
  </div>

</body>
</html>
