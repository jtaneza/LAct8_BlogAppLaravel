<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 p-4 rounded-lg shadow-md">
            ✍️ Create New Blog
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-200">
            
            <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Blog Title --}}
                <div>
                    <label for="title" class="block text-lg font-medium text-gray-800 mb-2">
                        Blog Title
                    </label>
                    <input type="text" name="title" id="title" placeholder="Enter your blog title"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition duration-200">
                </div>

                {{-- Blog Content --}}
                <div>
                    <label for="content" class="block text-lg font-medium text-gray-800 mb-2">
                        Blog Content
                    </label>
                    <textarea name="content" id="content" rows="5" placeholder="Write something meaningful..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition duration-200"></textarea>
                </div>

                {{-- Upload Image --}}
                <div>
                    <label for="image" class="block text-lg font-medium text-gray-800 mb-2">
                        Upload Blog Image
                    </label>
                    <input type="file" name="image" id="image"
                        class="w-full border border-gray-300 rounded-lg bg-gray-50 cursor-pointer focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end space-x-4 pt-4">
                    <a href="{{ route('blogs.index') }}"
                        class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-200">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow-md transition duration-200">💾 Save Blog</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
