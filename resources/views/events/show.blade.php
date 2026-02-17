@extends('layouts.auth')

@section('title', $event->nm_title . ' - Event Planner')

@section('content')
<div class="min-h-screen bg-gray-50">
    
    <!-- Hero Section avec l'image de l'événement -->
<section class="container mx-auto px-6 mb-16">
                <div class="relative bg-black rounded-2xl overflow-hidden shadow-2xl">
                                           <div class="relative h-[500px]">
            <img src="{{ asset('storage/' . $event->nm_image) }}" 
                 alt="{{ $event->nm_title }}" 
                 class="w-full h-full object-cover">
            
            <!-- Badge Categorie -->
            <div class="absolute top-8 left-8">
                <span class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-bold uppercase">
                    {{ $event->categorie->nm_name ?? 'Event' }}
                </span>
            </div>

            <!-- Overlay gradient -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

            <!-- Content Overlay -->
            <div class="absolute bottom-0 left-0 right-0 p-8 md:p-12 text-white">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $event->nm_title }}</h1>
                <p class="text-xl md:text-2xl font-light mb-6">{{ $event->nm_place }}</p>
                <!-- Modal Book Event -->
             <!-- Book Now Button -->
           <div x-data="{ showModal: false }">

    <!-- Book Now Button -->
    <button @click="showModal = true"
            class="mt-8 bg-purple-600 hover:bg-purple-700 text-white px-8 py-4 rounded-lg font-bold text-lg shadow-2xl transition transform hover:scale-105">
        Book now
    </button>

    <!-- Modal -->
    <div x-show="showModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto">

        <!-- Overlay -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"
             @click="showModal = false"></div>

        <!-- Modal Content -->
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-8"
                 @click.away="showModal = false"
                 x-transition>

                <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                    Book Event
                </h2>

                <form action="{{ route('registrations.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="nm_event_id" value="{{ $event->nm_id }}">
                    <div class="flex gap-3 mt-6">
                        <button type="button"
                                @click="showModal = false"
                                class="flex-1 border text-black px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 bg-purple-600 text-white px-4 py-2 rounded-lg">
                            Book now
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column - Description -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-xl p-8 shadow-sm">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Description</h2>
                    <div class="text-gray-600 leading-relaxed space-y-4">
                        <p>{{ $event->nm_description}}</p>
                        
                    </div>
                </div>
            </div>

            <!-- Right Column - Event Info -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Hours Card -->
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Hours</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <span class="text-gray-600">{{ $event->nm_start_date->format('l') }}</span>
                            <span class="font-semibold text-purple-600">{{ $event->nm_start_date->format('g:i A') }} - {{ $event->nm_end_date->format('H:i A') }}</span>
                        </div>
                        @if($event->nm_start_date->format('Y-m-d') != $event->nm_end_date->format('Y-m-d'))
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">{{ $event->nm_end_date->format('l') }}</span>
                            <span class="font-semibold text-purple-600">{{ $event->nm_end_date->format('g:i A') }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Capacity Card -->
                <div class="bg-white rounded-xl p-6 shadow-sm">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Capacity</h3>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Seats number:</span>
                        <span class="text-2xl font-bold text-purple-600">{{ $event->nm_capacity }} persons</span>
                    </div>
                </div>

               
            </div>

        </div>
    </section>

    <!-- Other Events Section -->
    <section class="container mx-auto px-6 py-12">
        <h3 class="text-3xl font-bold mb-8 text-gray-900">
            Other events you may like
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedEvents ?? [] as $relatedEvent)
            <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('storage/' . $relatedEvent->nm_image) }}" 
                         alt="{{ $relatedEvent->nm_title }}" 
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    
                    <div class="absolute top-3 left-3 bg-white px-3 py-1 rounded-lg text-xs font-bold text-gray-700">
                        {{ $relatedEvent->categorie->nm_name ?? 'Event' }}
                    </div>
                </div>

                <div class="p-5">
                    <h4 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">
                        {{ $relatedEvent->nm_title }}
                    </h4>
                    
                    <div class="flex items-center text-sm text-gray-500 mb-1">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        {{ $relatedEvent->nm_start_date->format('M d, Y') }}
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        </svg>
                        {{ $relatedEvent->nm_place }}
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <span class="text-xl font-bold text-gray-900">
                            {{ $relatedEvent->nm_price > 0 ? $relatedEvent->nm_price . ' TND' : 'FREE' }}
                        </span>
                        <a href="{{ route('events.show', $relatedEvent->nm_id) }}" 
                           class="bg-purple-600 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-purple-700 transition-colors">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

</div>
@endsection