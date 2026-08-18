@extends('layouts.admin')
@section('title', 'Edit: ' . $category->name)
@section('page_title', 'Edit Category')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-brand-primary text-sm mb-6 inline-flex items-center space-x-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        <span>Back to Categories</span>
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mt-2">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">Emoji Icon</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon) }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all text-2xl" maxlength="10">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea name="description" id="description" rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all resize-none">{{ old('description', $category->description) }}</textarea>
            </div>

            <div>
                <label for="color" class="block text-sm font-semibold text-gray-700 mb-2">Gradient Color</label>
                <select name="color" id="color" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                    @foreach(['from-pink-500 to-rose-600' => 'Pink', 'from-purple-500 to-indigo-600' => 'Purple', 'from-amber-500 to-orange-600' => 'Orange', 'from-emerald-500 to-teal-600' => 'Green', 'from-blue-500 to-cyan-600' => 'Blue', 'from-red-500 to-rose-600' => 'Red'] as $val => $label)
                        <option value="{{ $val }}" {{ old('color', $category->color) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid sm:grid-cols-3 gap-6">
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-gray-700 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm font-medium text-gray-700">Active</span>
                    </label>
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $category->is_featured) ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm font-medium text-gray-700">Featured on Home</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-brand-primary to-pink-500 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
