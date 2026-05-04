<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Comments') }}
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
                                <th scope="col" class="px-6 py-3">{{ __('Author') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Comment') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Post') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Date') }}</th>
                                <th scope="col" class="px-6 py-3">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($comments as $comment)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $comment->user ? $comment->user->name : __('Guest') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="truncate w-64" title="{{ $comment->content }}">{{ $comment->content }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('posts.show', $comment->post) }}" class="text-indigo-600 hover:underline truncate block w-48" title="{{ $comment->post->title }}">{{ $comment->post->title }}</a>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($comment->is_approved)
                                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ __('Approved') }}</span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ __('Pending') }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $comment->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <form action="{{ route('admin.comments.toggle-approval', $comment) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-blue-600 hover:underline">
                                                {{ $comment->is_approved ? __('Unapprove') : __('Approve') }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center">{{ __('No comments found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $comments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
