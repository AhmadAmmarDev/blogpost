<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 text-sm font-medium text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">{{ __('Title') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Author') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Comments') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Date') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        <a href="{{ route('posts.show', $post) }}" class="text-indigo-600 hover:text-indigo-900">{{ $post->title }}</a>
                                    </td>
                                    <td class="px-6 py-4">{{ $post->author->name }}</td>
                                    <td class="px-6 py-4">{{ $post->comments_count }}</td>
                                    <td class="px-6 py-4">{{ $post->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:underline">{{ __('Edit') }}</a>
                                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center">{{ __('No posts found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
