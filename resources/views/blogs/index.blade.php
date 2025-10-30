<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-indigo-600 via-blue-500 to-purple-500 text-white py-6 px-6 rounded-2xl shadow-lg flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight flex items-center gap-2">
                    📰 {{ __('My Blogs') }}
                </h2>
                <p class="text-blue-100 text-sm mt-1">Manage, edit, and share your latest posts</p>
            </div>
            <a href="{{ route('blogs.create') }}"
               class="bg-white text-indigo-700 px-4 py-2 rounded-xl font-semibold hover:bg-indigo-100 transition duration-200 flex items-center gap-2 shadow-md">
                ➕ New Blog
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Success message --}}
            @if (session('success'))
                <div class="mb-6 bg-green-100 text-green-800 border border-green-300 rounded-xl p-4 shadow-sm flex items-center gap-2">
                    ✅ {{ session('success') }}
                </div>
            @endif

            {{-- If no blogs --}}
            @if ($blogs->isEmpty())
                <div class="text-center py-20 text-gray-500">
                    <p class="text-lg font-semibold">You haven’t written any blogs yet.</p>
                    <p class="text-sm mt-1">Click “New Blog” above to start your first post!</p>
                </div>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($blogs as $blog)
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                            @if ($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="Blog image"
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-gray-400 text-4xl">
                                    🖼️
                                </div>
                            @endif
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-800 hover:text-indigo-600 transition">
                                    {{ $blog->title }}
                                </h3>
                                <p class="text-gray-600 mt-3 text-sm leading-relaxed">
                                    {{ Str::limit($blog->content, 120) }}
                                </p>
                                <div class="mt-5 flex justify-between items-center">
                                    <div class="text-xs text-gray-500">
                                        📅 {{ $blog->created_at->format('M d, Y') }}
                                    </div>
                                    <div class="flex gap-3 text-sm">
                                        <a href="{{ route('blogs.edit', $blog) }}"
                                           class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>
                                        <form action="{{ route('blogs.destroy', $blog) }}" method="POST"
                                              onsubmit="return confirm('Delete this blog?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
