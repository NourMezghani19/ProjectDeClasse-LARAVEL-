@extends('layouts.app')
@section('title', 'User Registrations')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-900">User Registrations</h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Event Title</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Start Date</th>
                    <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">User's Email</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($registrations as $user)
                    @foreach($user->events as $event)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $event->nm_title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($event->nm_start_date)->format('M d, Y, g:i A') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $user->nm_email }}</td>
                    </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection