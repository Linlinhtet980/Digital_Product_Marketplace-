@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
    <div class="admin-categories-container" style="padding: 2rem;">
        <div class="header-action" style="margin-bottom: 2rem;">
            <h1 style="color: #333; margin: 0;">Edit Category</h1>
            <p style="color: #64748b;">Updating category: <strong>{{ $category->name }}</strong></p>
        </div>

        <!-- Edit Category Form -->
        <div class="form-card"
            style="max-width: 500px; background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <form action="{{ route('categories.update', $category->slug) }}" method="POST">
                @csrf
                @method('PUT') {{-- Update လုပ်မှာဖြစ်လို့ PUT method သုံးရပါမယ် --}}

                <div style="margin-bottom: 1.5rem;">
                    <label for="name"
                        style="display: block; margin-bottom: 0.5rem; color: #64748b; font-weight: 500;">Category
                        Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                        style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box; font-size: 16px;">
                    @error('name')
                        <small style="color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn-primary"
                        style="flex: 2; border: none; background: #0e76de; color: white; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                        Update Category
                    </button>
                    <a href="{{ route('categories.index') }}"
                        style="flex: 1; text-align: center; text-decoration: none; background: #f1f5f9; color: #475569; padding: 12px; border-radius: 8px; font-weight: 600;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection