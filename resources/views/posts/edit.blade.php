<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Article') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto">
                <header class="mb-10">
                    <h1 class="text-3xl font-bold mb-2 text-slate-900">Edit Article</h1>
                    <p class="text-slate-500">Update your content and refine your message.</p>
                </header>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        @honeypot
                        <div>
                            <label for="title" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" 
                                class="w-full px-5 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            @error('title')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="attachments" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Add Attachments</label>
                            <input type="file" name="attachments[]" id="attachments" multiple
                                class="w-full px-5 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        </div>

                        <div>
                            <label for="content" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Content</label>
                            <textarea name="content" id="content" rows="10" 
                                class="w-full px-5 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">{{ old('content', $post->content) }}</textarea>
                            @error('content')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-4 pt-4">
                            <a href="{{ route('posts.show', $post) }}" class="px-6 py-3 text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancel</a>
                            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 active:scale-95">
                                Update Article
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
