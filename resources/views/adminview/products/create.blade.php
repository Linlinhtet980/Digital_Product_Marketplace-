<!-- ၁။ Admin Layout ကို လှမ်းယူသုံးမည် -->
@extends('layouts.admin')

<!-- ၂။ Title ကို အစားထိုးမည် -->
@section('title', 'Upload Product')

<!-- ၃။ ဒီ Page အတွက် သီးသန့်လိုမည့် CSS ကို Stack ထဲ ထိုးထည့်မည် -->
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admincontant/products/create.css') }}">
@endpush

<!-- ၄။ Main Content ကို အစားထိုးမည် -->
@section('content')
    <div class="form-container">
        <h2>Upload New Digital Product</h2>

        <!-- Flash Message -->
        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif
        @if(session('error'))
            <p style="color: red;">{{ session('error') }}</p>
        @endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf 
            
            <div class="form-group">
                <label>Product Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
                @error('title') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" required>{{ old('description') }}</textarea>
                @error('description') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Price (MMK)</label>
                <input type="number" name="price" value="{{ old('price') }}" required>
                @error('price') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Cover Image (JPEG/PNG/JPG/WEBP)</label>
                <input type="file" name="cover_image" accept="image/*" required>
                @error('cover_image') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Digital File (PDF/DOC/ZIP)</label>
                <input type="file" name="file_path" required>
                @error('file_path') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn-submit">Upload Product</button>
        </form>
    </div>
@endsection