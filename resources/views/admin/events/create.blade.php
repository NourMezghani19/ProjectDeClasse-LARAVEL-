@extends('layouts.app')

@section('title', 'Create a new event')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Create a new event</h1>

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-lg p-8">
            @csrf <!-- CSRF token for security -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Title</label>
                    <input type="text" name="nm_title" value="{{ old('nm_title') }}" class="w-full border rounded-lg px-4 py-3 @error('nm_title') border-red-500 @enderror">
                    @error('nm_title') 
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p> 
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Catégory</label>
                    <select name="nm_category_id" class="w-full border rounded-lg px-4 py-3">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->nm_id }}" {{ old('nm_category_id') == $cat->nm_id ? 'selected' : '' }}><!-- Garder la sélection en cas d'erreur de validation -->
                                {{ $cat->nm_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('nm_category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Description</label>
                    <textarea name="nm_description" rows="5" class="w-full border rounded-lg px-4 py-3">{{ old('nm_description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Start Date </label>
                    <input type="datetime-local" name="nm_start_date" value="{{ old('nm_start_date') }}" class="w-full border rounded-lg px-4 py-3">
                    @error('nm_start_date') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">End Date </label>
                    <input type="datetime-local" name="nm_end_date" value="{{ old('nm_end_date') }}" class="w-full border rounded-lg px-4 py-3">
                    @error('nm_end_date') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Place </label>
                    <input type="text" name="nm_place" value="{{ old('nm_place') }}" class="w-full border rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Price (0 = free) </label>
                    <input type="number" name="nm_price" value="{{ old('nm_price', 0) }}" min="0" class="w-full border rounded-lg px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Capacity </label>
                    <input type="number" name="nm_capacity" value="{{ old('nm_capacity', 50) }}" min="1" class="w-full border rounded-lg px-4 py-3">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Cover Image</label>
                    <input type="file" name="nm_image" accept="image/*" class="w-full border rounded-lg px-4 py-3">
                </div>
            </div>

            <div class="mt-10">
                <button type="submit" class="bg-purple-600 text-white px-8 py-4 rounded-lg font-medium hover:bg-purple-700 w-full md:w-auto">
                    Create Event
                </button>
            </div>
        </form>
    </div>
@endsection