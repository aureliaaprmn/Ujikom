@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
    <p class="text-sm text-gray-600">Welcome back, {{ Auth::user()->name }}!</p>
</div>

<!-- Stats Cards -->
<div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
    <!-- Total Posts -->
    <div class="flex items-center p-4 bg-white rounded-lg shadow-sm">
        <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
        </div>
        <div>
            <p class="mb-2 text-sm font-medium text-gray-600">Total Posts</p>
            <p class="text-lg font-semibold text-gray-700">{{ $totalPosts }}</p>
        </div>
    </div>

    <!-- Total Gallery -->
    <div class="flex items-center p-4 bg-white rounded-lg shadow-sm">
        <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <div>
            <p class="mb-2 text-sm font-medium text-gray-600">Total Gallery</p>
            <p class="text-lg font-semibold text-gray-700">{{ $totalGalleries }}</p>
        </div>
    </div>

    <!-- Total Categories -->
    <div class="flex items-center p-4 bg-white rounded-lg shadow-sm">
        <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"></path>
            </svg>
        </div>
        <div>
            <p class="mb-2 text-sm font-medium text-gray-600">Categories</p>
            <p class="text-lg font-semibold text-gray-700">{{ $totalCategories }}</p>
        </div>
    </div>

    <!-- Total Users -->
    <div class="flex items-center p-4 bg-white rounded-lg shadow-sm">
        <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
        </div>
        <div>
            <p class="mb-2 text-sm font-medium text-gray-600">Total Users</p>
            <p class="text-lg font-semibold text-gray-700">{{ $totalUsers }}</p>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid gap-6 mb-8 md:grid-cols-2">
    <!-- Recent Posts -->
    <div class="min-w-0 p-4 bg-white rounded-lg shadow-sm">
        <h4 class="mb-4 font-semibold text-gray-800">Recent Posts</h4>
        <div class="flow-root">
            <ul class="divide-y divide-gray-200">
                @forelse($recentPosts as $post)
                <li class="py-3">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <img class="w-10 h-10 rounded-full" src="{{ $post->image_url ?? 'https://via.placeholder.com/40' }}" alt="{{ $post->title }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">
                                {{ $post->title }}
                            </p>
                            <p class="text-sm text-gray-500 truncate">
                                {{ $post->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-blue-600 hover:text-blue-800">
                                View
                            </a>
                        </div>
                    </div>
                </li>
                @empty
                <li class="py-3 text-sm text-gray-500">No recent posts found.</li>
                @endforelse
            </ul>
        </div>
        <div class="mt-4 text-right">
            <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View all posts</a>
        </div>
    </div>

    <!-- Recent Gallery -->
    <div class="min-w-0 p-4 bg-white rounded-lg shadow-sm">
        <h4 class="mb-4 font-semibold text-gray-800">Recent Gallery</h4>
        <div class="grid grid-cols-3 gap-2">
            @forelse($recentGalleries as $gallery)
            <div class="relative group">
                <img class="object-cover w-full h-24 rounded-md" src="{{ $gallery->image_url ?? 'https://via.placeholder.com/150' }}" alt="{{ $gallery->title }}">
                <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-md opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.galeries.edit', $gallery) }}" class="p-1 text-white bg-blue-500 rounded-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 py-3 text-sm text-gray-500">No recent gallery items found.</div>
            @endforelse
        </div>
        <div class="mt-4 text-right">
            <a href="{{ route('admin.galeries.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View all gallery</a>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="p-4 bg-white rounded-lg shadow-sm">
    <h4 class="mb-4 font-semibold text-gray-800">Quick Actions</h4>
    <div class="grid gap-4 md:grid-cols-3">
        <a href="{{ route('admin.posts.create') }}" class="flex items-center p-4 text-gray-700 transition-colors duration-200 transform bg-gray-100 rounded-lg hover:bg-blue-100">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium">Add New Post</p>
                <p class="text-xs text-gray-500">Create a new blog post</p>
            </div>
        </a>

        <a href="{{ route('admin.galeries.create') }}" class="flex items-center p-4 text-gray-700 transition-colors duration-200 transform bg-gray-100 rounded-lg hover:bg-green-100">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium">Add to Gallery</p>
                <p class="text-xs text-gray-500">Upload new images</p>
            </div>
        </a>

        <a href="{{ route('admin.kategoris.create') }}" class="flex items-center p-4 text-gray-700 transition-colors duration-200 transform bg-gray-100 rounded-lg hover:bg-yellow-100">
            <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium">Add Category</p>
                <p class="text-xs text-gray-500">Create a new category</p>
            </div>
        </a>
    </div>
</div>
@endsection
