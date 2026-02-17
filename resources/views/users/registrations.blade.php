@extends('layouts.auth')

@section('title', 'My inscriptions - Event Planner')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My inscriptions</h1>

    @if($registrations->isEmpty())
        <div class="text-center py-16 bg-white rounded-xl shadow">
            <p class="text-xl text-gray-600 mb-6">You are not registered for any events yet.</p>
            <a href="{{ route('events.index') }}" class="inline-block bg-purple-600 text-white px-8 py-4 rounded-lg hover:bg-purple-700">
                Discover events
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($registrations as $event)
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    @if($event->nm_image)
                        <img src="{{ asset('storage/' . $event->nm_image) }}" class="w-full h-48 object-cover">
                    @endif

                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">{{ $event->nm_title }}</h3>
                        <p class="text-gray-600 mb-4">
                            {{ $event->nm_start_date->format('d M Y - H:i') }}
                        </p>

                        <div class="flex justify-between items-center">
                            <span class="{{ $event->nm_price == 0 ? 'text-green-600' : 'text-purple-600 font-medium' }}">
                                {{ $event->nm_price == 0 ? 'Gratuit' : $event->nm_price . ' TND' }}
                            </span>

                            <form action="{{ route('events.unregister', $event) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                    Unregister
                                </button>
                            </form>
                        </div>

                        <a href="{{ route('events.show', $event) }}" 
                           class="mt-4 block text-center bg-purple-100 text-purple-700 py-2 rounded-lg hover:bg-purple-200">
                            View details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $registrations->links() }}
        </div>
    @endif
</div>
@endsection