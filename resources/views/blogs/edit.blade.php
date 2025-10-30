<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-500 text-white py-4 px-6 rounded-xl shadow-md">
            <h2 class="text-2xl font-bold leading-tight">
                ✏️ {{ __('Edit Blog') }}
            </h2>
            <p class="text-sm text-purple-100 mt-1">Update your blog content and image</p>
        </div>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 overflow-hidden shadow-xl rounded-2xl hover:shadow-2xl transition duration-300">
                <div class="p-8">
                    <form method="POST" action="{{ route('blogs.update', $blog) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div>
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">🏷️ Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}" required
                                   class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500 shadow-sm p-3">
                        </div>

                        {{-- Content --}}
                        <div>
                            <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">📝 Content</label>
                            <textarea name="content" id="content" rows="8" required
                                      class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500 shadow-sm p-3">{{ old('content', $blog->content) }}</textarea>
                        </div>

                        {{-- Image --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">📸 Blog Image</label>
                            @if ($blog->image)
                                <img src="{{ asset('storage/'.$blog->image) }}" class="w-40 h-40 rounded-lg mb-3 object-cover border">
                            @endif
                            <input type="file" name="image" accept="image/*"
                                   class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer
                                          file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0
                                          file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200">
                        </div>

                        {{-- Buttons --}}
                        <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('blogs.index') }}"
                               class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                                ← Cancel
                            </a>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700 focus:ring-4 focus:ring-purple-300 transition">
                                💾 Update Blog
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
