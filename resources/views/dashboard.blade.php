<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl mb-8">
                <div class="p-8 text-gray-900 flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">{{ __('Welcome back') }}, {{ Auth::user()->name }}! 👋</h1>
                        <p class="text-slate-500">{{ __('Here\'s what\'s happening with your blog today.') }}</p>
                    </div>
                    <div class="hidden md:block">
                        <span class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-full font-bold text-sm uppercase tracking-widest">
                            {{ __(ucfirst(Auth::user()->role)) }} {{ __('Account') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                        </div>
                        <span class="text-emerald-500 font-bold text-sm">+12%</span>
                    </div>
                    <h3 class="text-slate-500 font-medium mb-1">{{ __('Total Articles') }}</h3>
                    <p class="text-3xl font-bold text-slate-900">{{ $stats['total_posts'] }}</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-violet-50 text-violet-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </div>
                        <span class="text-slate-400 font-bold text-sm">Lifetime</span>
                    </div>
                    <h3 class="text-slate-500 font-medium mb-1">{{ __('My Contributions') }}</h3>
                    <p class="text-3xl font-bold text-slate-900">{{ $stats['my_posts'] }}</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </div>
                        <span class="text-emerald-500 font-bold text-sm">+5.2k</span>
                    </div>
                    <h3 class="text-slate-500 font-medium mb-1">{{ __('Total Views') }}</h3>
                    <p class="text-3xl font-bold text-slate-900">12,405</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                <h3 class="text-xl font-bold mb-6 text-slate-900">{{ __('Quick Actions') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('posts.create') }}" class="flex items-center p-4 bg-slate-50 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all group">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center mr-4 group-hover:bg-indigo-500 shadow-sm">
                            <svg class="w-5 h-5 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </div>
                        <span class="font-bold">{{ __('Create Post') }}</span>
                    </a>

                    <a href="{{ route('posts.index') }}" class="flex items-center p-4 bg-slate-50 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all group">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center mr-4 group-hover:bg-indigo-500 shadow-sm">
                            <svg class="w-5 h-5 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </div>
                        <span class="font-bold">{{ __('View Blog') }}</span>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="flex items-center p-4 bg-slate-50 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all group">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center mr-4 group-hover:bg-indigo-500 shadow-sm">
                            <svg class="w-5 h-5 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <span class="font-bold">{{ __('Edit Profile') }}</span>
                    </a>

                    <div class="flex items-center p-4 bg-slate-100/50 rounded-2xl opacity-50 cursor-not-allowed">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center mr-4 shadow-sm">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <span class="font-bold">{{ __('Settings') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
