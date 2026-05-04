<x-app-layout>
    @push('head')
        <x-seo :title="$post->title" :post="$post" type="article" />
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto">
                <a href="{{ route('posts.index') }}" class="inline-flex items-center text-slate-400 hover:text-indigo-600 mb-8 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to articles
                </a>

                <article class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 mb-8">
                    <header class="mb-10">
                        <div class="flex items-center space-x-3 mb-6 text-sm">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full font-bold uppercase tracking-wider">Technology</span>
                            <span class="text-slate-400">•</span>
                            <time class="text-slate-400">{{ $post->created_at->format('M d, Y') }}</time>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-bold mb-8 leading-tight tracking-tight text-slate-900">{{ $post->title }}</h1>
                        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-lg">
                                    {{ substr($post->author->name ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900">{{ $post->author->name ?? 'Admin' }}</div>
                                    <div class="text-slate-400 text-sm">Senior Tech Writer</div>
                                </div>
                            </div>
                            
                            @can('update', $post)
                            <div class="flex space-x-2">
                                <a href="{{ route('posts.edit', $post) }}" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                            @endcan
                        </div>
                    </header>

                    <div class="prose prose-lg prose-indigo max-w-none text-slate-700 leading-relaxed mb-12">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    @if($post->attachments->count() > 0)
                    <div class="border-t border-slate-100 pt-8 mt-8">
                        <h3 class="text-xl font-bold text-slate-900 mb-6">Attachments & Media</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($post->attachments as $attachment)
                                <div class="group relative aspect-video overflow-hidden rounded-2xl bg-slate-100 border border-slate-200 hover:border-indigo-300 transition-all">
                                    @if(Str::endsWith(strtolower($attachment->path), ['.jpg', '.jpeg', '.png', '.webp', '.gif', '.avif', '.svg', '.bmp']))
                                        <img src="{{ asset('storage/' . $attachment->path) }}" alt="{{ $attachment->alt_text }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="flex flex-col items-center justify-center h-full text-slate-400">
                                            <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                            <span class="text-xs font-bold uppercase tracking-widest">Document</span>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <a href="{{ asset('storage/' . $attachment->path) }}" target="_blank" class="p-3 bg-white rounded-full text-slate-900 hover:bg-indigo-600 hover:text-white transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </article>

                <!-- Comments Section -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h3 class="text-2xl font-bold text-slate-900 mb-8">{{ __('Comments') }} ({{ $post->comments()->where('is_approved', true)->count() }})</h3>
                    
                    @auth
                    <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-10">
                        @csrf
                        <div class="mb-4">
                            <label for="content" class="sr-only">{{ __('Your Comment') }}</label>
                            <textarea id="content" name="content" rows="4" class="block w-full rounded-2xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors" placeholder="{{ __('Add to the discussion...') }}" required></textarea>
                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>
                        <div class="flex justify-end">
                            <x-primary-button>
                                {{ __('Post Comment') }}
                            </x-primary-button>
                        </div>
                    </form>
                    @else
                    <div class="mb-10 p-4 bg-slate-50 rounded-xl text-center">
                        <p class="text-slate-600">{{ __('Please log in to leave a comment.') }} <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">{{ __('Log in') }}</a></p>
                    </div>
                    @endauth

                    <div class="space-y-6">
                        @forelse($post->comments()->with('user')->where('is_approved', true)->latest()->get() as $comment)
                            <div class="flex space-x-4 p-4 rounded-2xl bg-slate-50">
                                <div class="shrink-0">
                                    <div class="w-10 h-10 rounded-full bg-indigo-200 flex items-center justify-center text-indigo-800 font-bold">
                                        {{ substr($comment->user->name ?? 'G', 0, 1) }}
                                    </div>
                                </div>
                                <div class="flex-grow">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="font-bold text-slate-900">{{ $comment->user->name ?? __('Guest') }}</h4>
                                        <span class="text-xs text-slate-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-slate-700">{{ $comment->content }}</p>
                                </div>
                                @can('delete', $comment)
                                <div class="shrink-0 flex items-start">
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this comment?') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-red-600 transition-colors" title="{{ __('Delete Comment') }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                @endcan
                            </div>
                        @empty
                            <p class="text-slate-500 italic">{{ __('No comments yet. Be the first to start the discussion!') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
