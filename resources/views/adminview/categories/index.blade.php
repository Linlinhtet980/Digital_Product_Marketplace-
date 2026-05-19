@extends('layouts.admin')

@section('title', 'Category List')

@section('content')
    <div class="admin-categories-container" style="padding: 2rem;">
        <div class="header-action"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="color: #333; margin: 0;">Manage Categories</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success"
                style="background: #e6fffa; border: 1px solid #38b2ac; color: #234e52; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                {{ session('success') }}
            </div>
        @endif

        <div style="display: flex; gap: 2rem; align-items: flex-start;">
            <!-- Add Category Form -->
            <div class="form-card"
                style="flex: 0 0 350px; background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                <h3 style="margin-top: 0; color: #1e293b;">Add New Category</h3>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1.5rem;">
                        <label for="name"
                            style="display: block; margin-bottom: 0.5rem; color: #64748b; font-weight: 500;">Category
                            Name</label>
                        <input type="text" name="name" id="name" required
                            style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; box-sizing: border-box;">
                        @error('name')
                            <small style="color: #ef4444; margin-top: 4px; display: block;">{{ $message }}</small>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary"
                        style="width: 100%; border: none; background: #0e76de; color: white; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: background 0.3s hover: { background: #0c63bc; }">
                        Create Category
                    </button>
                </form>
            </div>

            <!-- Category Table -->
            <div class="table-card"
                style="flex: 1; background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr>
                            <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">ID</th>
                            <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">Name</th>
                            <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">Slug</th>
                            <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b; text-align: right;">Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 1rem 1.5rem; color: #94a3b8;">{{ $category->id }}</td>
                                <td style="padding: 1rem 1.5rem;">
                                    <span style="font-weight: 600; color: #1e293b;">{{ $category->name }}</span>
                                </td>
                                <td style="padding: 1rem 1.5rem;">
                                    <span
                                        style="background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 6px; font-size: 13px;">{{ $category->slug }}</span>
                                </td>
                                <td style="padding: 1rem 1.5rem; text-align: right;">
                                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                                        <a href="{{ route('categories.edit', $category->slug) }}"
                                            style="color: #64748b; font-size: 18px;"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('categories.destroy', $category->slug) }}" method="POST"
                                            onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                style="background: none; border: none; color: #ef4444; font-size: 18px; cursor: pointer;"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection