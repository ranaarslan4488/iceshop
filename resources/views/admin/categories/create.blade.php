@extends('layouts.admin')
@section('title', 'Add Category')
@section('page_title', 'Add Category')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-brand-primary text-sm mb-6 inline-flex items-center space-x-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        <span>Back to Categories</span>
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mt-2">
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" placeholder="e.g. Ice Cream">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">Emoji Icon</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', '🍨') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all text-2xl" maxlength="10">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" id="description" rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all resize-none" placeholder="Short category description">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="color" class="block text-sm font-semibold text-gray-700 mb-2">Gradient Color</label>
                <select name="color" id="color" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                    <option value="from-pink-500 to-rose-600" {{ old('color') == 'from-pink-500 to-rose-600' ? 'selected' : '' }}>Pink</option>
                    <option value="from-purple-500 to-indigo-600" {{ old('color') == 'from-purple-500 to-indigo-600' ? 'selected' : '' }}>Purple</option>
                    <option value="from-amber-500 to-orange-600" {{ old('color') == 'from-amber-500 to-orange-600' ? 'selected' : '' }}>Orange</option>
                    <option value="from-emerald-500 to-teal-600" {{ old('color') == 'from-emerald-500 to-teal-600' ? 'selected' : '' }}>Green</option>
                    <option value="from-blue-500 to-cyan-600" {{ old('color') == 'from-blue-500 to-cyan-600' ? 'selected' : '' }}>Blue</option>
                    <option value="from-red-500 to-rose-600" {{ old('color') == 'from-red-500 to-rose-600' ? 'selected' : '' }}>Red</option>
                </select>
            </div>

            <div class="grid sm:grid-cols-3 gap-6">
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-gray-700 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm font-medium text-gray-700">Active</span>
                    </label>
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm font-medium text-gray-700">Featured on Home</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-brand-primary to-pink-500 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">Create Category</button>
                <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
