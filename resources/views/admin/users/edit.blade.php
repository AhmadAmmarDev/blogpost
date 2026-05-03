<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User: ') . $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label for="name" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                class="w-full px-5 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            @error('name') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                class="w-full px-5 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            @error('email') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="p-6 bg-amber-50 border border-amber-100 rounded-2xl mb-6">
                            <h3 class="text-amber-800 font-bold mb-2">Change Password</h3>
                            <p class="text-amber-700 text-sm mb-4">Leave blank if you don't want to change the password.</p>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="password" class="block text-xs font-bold text-amber-900 mb-1 uppercase tracking-wider">New Password</label>
                                    <input type="password" name="password" id="password"
                                        class="w-full px-4 py-2 bg-white border border-amber-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all">
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-xs font-bold text-amber-900 mb-1 uppercase tracking-wider">Confirm New</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="w-full px-4 py-2 bg-white border border-amber-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all">
                                </div>
                                @error('password') <p class="col-span-2 mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-4 uppercase tracking-wide">Update Roles</label>
                            <div class="space-y-2">
                                @foreach($roles as $role)
                                <label class="flex items-center space-x-3 p-4 bg-slate-50 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors">
                                    <input type="checkbox" name="roles[]" value="{{ $role->name }}" 
                                        @if($user->hasRole($role->name)) checked @endif
                                        class="rounded text-indigo-600 focus:ring-indigo-500">
                                    <span class="font-bold text-slate-700">{{ $role->name }}</span>
                                </label>
                                @endforeach
                            </div>
                            @error('roles') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-100">
                            <a href="{{ route('admin.users.index') }}" class="text-slate-500 font-bold hover:text-slate-700 transition-colors">Cancel</a>
                            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">
                                Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
