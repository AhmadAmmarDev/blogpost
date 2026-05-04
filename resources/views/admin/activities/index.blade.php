<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Activity Logs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-slate-100">
                <div class="p-8">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="py-4 px-6 font-bold text-slate-700">{{ __('User') }}</th>
                                <th class="py-4 px-6 font-bold text-slate-700">{{ __('Description') }}</th>
                                <th class="py-4 px-6 font-bold text-slate-700">{{ __('Subject') }}</th>
                                <th class="py-4 px-6 font-bold text-slate-700">{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $activity)
                                <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 px-6">
                                        {{ $activity->causer->name ?? __('System') }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider 
                                            {{ $activity->description === 'created' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                            {{ $activity->description === 'updated' ? 'bg-amber-50 text-amber-600' : '' }}
                                            {{ $activity->description === 'deleted' ? 'bg-rose-50 text-rose-600' : '' }}
                                        ">
                                            {{ __($activity->description) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-slate-500">
                                        {{ class_basename($activity->subject_type) }} (ID: {{ $activity->subject_id }})
                                    </td>
                                    <td class="py-4 px-6 text-slate-400 text-sm">
                                        {{ $activity->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-8">
                        {{ $activities->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
