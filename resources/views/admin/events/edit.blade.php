@extends('layouts.app')
@section('title', 'Edit an event')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-indigo-900">Edit : {{ $event->nm_title }}</h1>

    <form action="{{ route('admin.events.update', $event->nm_id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-lg p-8 space-y-6">
        @csrf 
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                <input type="text" name="nm_title" value="{{ old('nm_title', $event->nm_title) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                <select name="nm_category_id" class="w-full border rounded-lg px-4 py-2">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->nm_id }}" {{ $event->nm_category_id == $cat->nm_id ? 'selected' : '' }}>
                            {{ $cat->nm_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Place</label>
                <input type="text" name="nm_place" value="{{ old('nm_place', $event->nm_place) }}" class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Price (TND)</label>
                <input type="number" name="nm_price" value="{{ old('nm_price', $event->nm_price) }}" class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Start Date</label>
                <input type="datetime-local" name="nm_start_date" value="{{ old('nm_start_date', $event->nm_start_date->format('Y-m-d\TH:i')) }}" class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">End Date</label>
                <input type="datetime-local" name="nm_end_date" value="{{ old('nm_end_date', $event->nm_end_date->format('Y-m-d\TH:i')) }}" class="w-full border rounded-lg px-4 py-2">
            </div>

            <div class="md:col-span-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Capacity</label>
                <input type="number" name="nm_capacity" value="{{ old('nm_capacity', $event->nm_capacity) }}" class="w-full border rounded-lg px-4 py-2">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
            <textarea name="nm_description" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('nm_description', $event->nm_description) }}</textarea>
        </div>

        <div class="border-t pt-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Image of event</label>
            @if($event->nm_image)
                <div class="mb-4">
                    <p class="text-xs text-gray-500 mb-1">Current image : </p>
                    <img src="{{ asset('storage/' . $event->nm_image) }}" class="h-32 rounded-lg border shadow-sm">
                </div>
            @endif
            <input type="file" name="nm_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        <div class="flex justify-end space-x-3 pt-6">
            <a href="{{ route('admin.events.index') }}" class="px-6 py-2 border rounded-lg text-gray-600 hover:bg-gray-50">Cancel</a>
           <button type="submit" class="bg-purple-600 text-white px-8 py-4 rounded-lg font-medium hover:bg-purple-700 w-full md:w-auto">
  
        Save changes
</button>
        </div>
    </form>
</div>
@endsection