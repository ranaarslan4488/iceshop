@extends('layouts.admin')
@section('title', 'Edit: ' . $product->name)
@section('page_title', 'Edit Product')

@section('content')

<div class="max-w-3xl">
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-brand-primary text-sm mb-6 inline-flex items-center space-x-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        <span>Back to Products</span>
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mt-2">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Product Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">Price (Rs.) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required min="0" step="0.01"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                    @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                    <select name="category" id="category" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ old('category', $product->category) == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-sm font-semibold text-gray-700 mb-2">Short Description</label>
                <input type="text" name="short_description" id="short_description" value="{{ old('short_description', $product->short_description) }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all" maxlength="500">
                @error('short_description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Full Description <span class="text-red-500">*</span></label>
                <textarea name="description" id="description" rows="5" required
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all resize-none">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div x-data="{ preview: null, hasNew: false }">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image</label>

                {{-- Current Image --}}
                <div class="mb-4" x-show="!hasNew">
                    <p class="text-xs text-gray-500 mb-2">Current image:</p>
                    <div class="w-32 h-32 rounded-xl overflow-hidden bg-gray-100">
                        @if(file_exists(public_path('storage/' . $product->image_path)))
                            <img src="{{ $product->image_url }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-pink-100 to-pink-200 flex items-center justify-center text-4xl">🍨</div>
                        @endif
                    </div>
                </div>

                <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-brand-primary/50 transition-colors">
                    <template x-if="preview">
                        <img :src="preview" class="mx-auto max-h-48 rounded-xl mb-4 object-cover">
                    </template>
                    <input type="file" name="image" accept="image/*"
                           @change="preview = URL.createObjectURL($event.target.files[0]); hasNew = true"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-pink file:text-brand-primary hover:file:bg-pink-200 file:cursor-pointer">
                    <p class="text-xs text-gray-400 mt-2">Leave empty to keep current image. JPEG, PNG, GIF, WebP - Max 2MB</p>
                </div>
                @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image_alt" class="block text-sm font-semibold text-gray-700 mb-2">Image Alt Text</label>
                <input type="text" name="image_alt" id="image_alt" value="{{ old('image_alt', $product->image_alt) }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
            </div>

            <div class="grid sm:grid-cols-3 gap-6">
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-gray-700 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $product->sort_order) }}" min="0"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-primary/30 focus:border-brand-primary outline-none transition-all">
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                               class="w-5 h-5 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm font-medium text-gray-700">Active</span>
                    </label>
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="w-5 h-5 rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm font-medium text-gray-700">Featured</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-gradient-to-r from-brand-primary to-pink-500 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">
                    Update Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
