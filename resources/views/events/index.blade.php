@extends('layouts.auth')

@section('title', 'Event Planner - Made for those who do')

@section('content')
<div class="gradient-border min-h-screen">
    <div class="bg-white min-h-screen">
       
       
        <!-- Hero Section -->
            <section class="container mx-auto px-6 mb-16">
                <div class="relative bg-black rounded-2xl overflow-hidden shadow-2xl">
                    <!-- Hero Image -->
                       <div class="relative h-[500px]">
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87" 
                             alt="Event audience" 
                             class="w-full h-full object-cover opacity-70">
                        
                       

                        <!-- Hero Text -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <h2 class="text-6xl font-bold text-white text-center leading-tight">
                                MADE FOR THOSE<br>WHO DO
                            </h2>
                        </div>
                    </div>
                </div>
            </section>

        <!-- Upcoming Events Section -->
        <section class="container mx-auto px-6 pb-16">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-3xl font-bold">
                    Upcoming <span class="text-purple-600">Events</span>
                </h3>
                
                <div class="flex items-center space-x-4">
                    <form method="GET" action="{{ route('events.index') }}" class="flex items-center space-x-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search"
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-600"
                    >
                    
                    <button type="submit" 
                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                        Search
                    </button>
                </form>
                </div>
            </div>

            <!-- Events Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($events as $event)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 group">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('storage/' . $event->nm_image) }}" 
                             alt="{{ $event->nm_title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-gray-700">
                            {{ $event->categorie->nm_name ?? 'Événement' }}
                        </div>
                    </div>

                    <div class="p-6">
                        <p class="text-[#7F56D9] text-xs font-bold uppercase tracking-widest mb-2">
                            {{ $event->nm_start_date->format('M d, Y • g:i A') }} <!-- Format de la date  -->
                        </p>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight h-14 line-clamp-2">
                            {{ $event->nm_title }}
                        </h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2 italic">
                            {{ $event->nm_place }}
                        </p>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                            <span class="text-2xl font-black text-gray-900">
                                {{ $event->nm_price > 0 ? $event->nm_price . ' TND' : 'FREE' }}
                            </span>
                            <a href="{{ route('events.show', $event->nm_id) }}" 
                               class="bg-[#7F56D9] text-white px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-[#6941C6] transition-colors shadow-lg shadow-purple-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">No events available at the moment.</p>
                </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection






