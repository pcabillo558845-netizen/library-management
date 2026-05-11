<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Book</h2>
            <a href="{{ route('books.index') }}" class="text-sm text-indigo-600 hover:underline">← Back to Library</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-8">
                <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="title" value="Title *" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                          value="{{ old('title', $book->title) }}" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="author" value="Author *" />
                            <x-text-input id="author" name="author" type="text" class="mt-1 block w-full"
                                          value="{{ old('author', $book->author) }}" required />
                            <x-input-error :messages="$errors->get('author')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="isbn" value="ISBN" />
                            <x-text-input id="isbn" name="isbn" type="text" class="mt-1 block w-full"
                                          value="{{ old('isbn', $book->isbn) }}" />
                            <x-input-error :messages="$errors->get('isbn')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="genre" value="Genre" />
                            <x-text-input id="genre" name="genre" type="text" class="mt-1 block w-full"
                                          value="{{ old('genre', $book->genre) }}" />
                            <x-input-error :messages="$errors->get('genre')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="published_year" value="Published Year" />
                            <x-text-input id="published_year" name="published_year" type="number"
                                          class="mt-1 block w-full" value="{{ old('published_year', $book->published_year) }}"
                                          min="1000" max="{{ date('Y') }}" />
                            <x-input-error :messages="$errors->get('published_year')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="description" value="Description" />
                        <textarea id="description" name="description" rows="4"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description', $book->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="cover_image" value="Cover Image URL" />
                        @if($book->cover_image)
                            <div class="mt-2 mb-2 flex items-center gap-3">
                                <img src="{{ $book->cover_image }}" alt="Current cover"
                                     class="h-24 w-16 object-cover rounded shadow">
                                <p class="text-xs text-gray-400">Current cover — paste a new URL to replace it</p>
                            </div>
                        @endif
                        <x-text-input id="cover_image" name="cover_image" type="url" class="mt-1 block w-full"
                                      value="{{ old('cover_image', $book->cover_image) }}" placeholder="https://..." />
                        <p class="mt-1 text-xs text-gray-400">Paste a direct link to the cover image.</p>
                        <x-input-error :messages="$errors->get('cover_image')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="read_link" value="Read Link (URL)" />
                        <x-text-input id="read_link" name="read_link" type="url" class="mt-1 block w-full"
                                      value="{{ old('read_link', $book->read_link) }}" placeholder="https://..." />
                        <p class="mt-1 text-xs text-gray-400">External link where users can read this book online.</p>
                        <x-input-error :messages="$errors->get('read_link')" class="mt-1" />
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <a href="{{ route('books.index') }}"
                           class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </a>
                        <x-primary-button>Update Book</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
