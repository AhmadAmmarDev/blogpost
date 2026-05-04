<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Brand Configuration') }}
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

                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Brand Logo -->
                    <div>
                        <x-input-label for="brand_logo" :value="__('Brand Logo')" />
                        @if($settings['brand_logo'])
                            <div class="mt-2 mb-4">
                                <img src="{{ asset('storage/' . $settings['brand_logo']) }}" alt="Logo" class="h-16 w-auto object-contain bg-slate-50 p-2 rounded border">
                            </div>
                        @endif
                        <input id="brand_logo" name="brand_logo" type="file" class="mt-1 block w-full text-sm text-slate-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100
                        "/>
                        <x-input-error class="mt-2" :messages="$errors->get('brand_logo')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Main Color -->
                        <div>
                            <x-input-label for="main_color" :value="__('Main Brand Color')" />
                            <div class="flex items-center gap-3 mt-1">
                                <input type="color" id="main_color" name="main_color" value="{{ $settings['main_color'] }}" class="h-10 w-20 rounded border border-gray-300 cursor-pointer p-1">
                                <code class="text-sm text-gray-600">{{ $settings['main_color'] }}</code>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">{{ __('Used for primary buttons, links, and navigation.') }}</p>
                            <x-input-error class="mt-2" :messages="$errors->get('main_color')" />
                        </div>

                        <!-- Accent Color -->
                        <div>
                            <x-input-label for="accent_color" :value="__('Accent Color')" />
                            <div class="flex items-center gap-3 mt-1">
                                <input type="color" id="accent_color" name="accent_color" value="{{ $settings['accent_color'] }}" class="h-10 w-20 rounded border border-gray-300 cursor-pointer p-1">
                                <code class="text-sm text-gray-600">{{ $settings['accent_color'] }}</code>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">{{ __('Used for highlights, badges, and secondary elements.') }}</p>
                            <x-input-error class="mt-2" :messages="$errors->get('accent_color')" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4 border-t">
                        <x-primary-button>{{ __('Save Configuration') }}</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
