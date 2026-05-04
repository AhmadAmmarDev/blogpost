<x-app-layout>
    @push('head')
        <x-seo :title="__('Insights & Articles')" :description="__('Exploring the intersection of technology and creativity.')" />
    @endpush

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Insights & Articles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                <header class="mb-12 text-center">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight text-slate-900">{{ __('Insights & Articles') }}</h1>
                    <p class="text-slate-500 text-lg">{{ __('Exploring the intersection of technology and creativity.') }}</p>
                </header>

                <div class="grid gap-8">
                    @forelse($posts as $post)
                        <article class="bg-white p-8 rounded-3xl transition-all hover:shadow-xl hover:shadow-indigo-100/50 group shadow-sm border border-slate-100">
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold uppercase tracking-wider">Technology</span>
                                <time class="text-slate-400 text-sm">{{ $post->created_at->format('M d, Y') }}</time>
                            </div>
                            <h2 class="text-2xl font-bold mb-4 group-hover:text-indigo-600 transition-colors text-slate-900">
                                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                            </h2>

                            @php
                                $coverImage = $post->attachments->filter(function($attachment) {
                                    return Str::endsWith(strtolower($attachment->path), ['.jpg', '.jpeg', '.png', '.webp', '.gif', '.avif', '.svg', '.bmp']);
                                })->first();
                            @endphp

                            @if($coverImage)
                                <div class="mb-6 rounded-2xl overflow-hidden aspect-video">
                                    <img src="{{ asset('storage/' . $coverImage->path) }}" alt="{{ $coverImage->alt_text ?: $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                            @endif

                            <p class="text-slate-600 mb-6 leading-relaxed">
                                {{ Str::limit($post->content, 200) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-violet-500 flex items-center justify-center text-white font-bold">
                                        {{ substr($post->author->name ?? 'A', 0, 1) }}
                                    </div>
                                    <span class="font-medium text-slate-700">{{ $post->author->name ?? 'Admin' }}</span>
                                </div>
                                <a href="{{ route('posts.show', $post) }}" class="text-indigo-600 font-bold flex items-center hover:translate-x-1 transition-transform">
                                    {{ __('Read More') }} 
                                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-slate-200">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 text-slate-400 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-700">{{ __('No posts yet') }}</h3>
                            <p class="text-slate-500 mb-6">{{ __('Be the first to share your thoughts!') }}</p>
                            <a href="{{ route('posts.create') }}" class="text-indigo-600 font-bold hover:underline">{{ __('Create your first post') }}</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
