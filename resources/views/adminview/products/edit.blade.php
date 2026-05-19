@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div style="padding: 2rem; max-width: 800px; margin: 0 auto;">
    <h2 style="color: #1e293b; margin-bottom: 2rem;">Edit Product: {{ $product->title }}</h2>

    <form action="{{ route('products.update', $product->slug) }}" method="POST" enctype="multipart/form-data" 
          style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Product Title</label>
            <input type="text" name="title" value="{{ old('title', $product->title) }}" required 
                   style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Category</label>
            <select name="category_id" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Price (MMK)</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" required 
                   style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Current Cover Image</label>
            <img src="{{ asset('storage/' . $product->cover_image) }}" style="width: 150px; border-radius: 8px; margin-bottom: 10px; display: block;">
            <input type="file" name="cover_image" accept="image/*" style="width: 100%;">
            <small style="color: #94a3b8;">Leave empty if you don't want to change the image.</small>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Description</label>
            <textarea name="description" rows="5" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px;">{{ old('description', $product->description) }}</textarea>
        </div>

        <button type="submit" style="width: 100%; padding: 14px; background: #0e76de; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer;">
            Update Product
        </button>
        
        <a href="{{ route('categories.index') }}" class="btn-cancel" style="width: 100%; padding: 14px; color: red; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; align-items: center;">
            Cancel
        </a>
    </form>
</div>
@endsection
