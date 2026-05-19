@extends('layouts.admin')

@section('title', 'Product List')

@section('content')
    <div class="admin-products-container" style="padding: 2rem;">
        <div class="header-action"
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="color: #333; margin: 0;">Products Inventory</h1>
            <a href="{{ route('products.create') }}" class="btn-primary"
                style="background: #0e76de; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success"
                style="background: #e6fffa; border: 1px solid #38b2ac; color: #234e52; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-card"
            style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr>
                        <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">ID</th>
                        <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">Cover</th>
                        <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">Title</th>
                        <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">Category</th>
                        <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">Price</th>
                        <th style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr
                            style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s hover: { background: #f8fafc; }">
                            <td style="padding: 1rem 1.5rem; font-weight: 600; color: #64748b;">
                                #{{ $product->id }}
                            </td>
                            <td style="padding: 1rem 1.5rem;">
                                <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->title }}"
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            </td>
                            <td style="padding: 1rem 1.5rem;">
                                <span style="display: block; font-weight: 600; color: #1e293b;">{{ $product->title }}</span>
                                <small style="color: #94a3b8; font-size: 12px;">Slug: {{ $product->slug }}</small>
                            </td>
                            <td style="padding: 1rem 1.5rem;">
                                <span
                                    style="background: #eff6ff; color: #2563eb; padding: 4px 12px; border-radius: 9999px; font-size: 13px;">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td style="padding: 1rem 1.5rem; font-weight: 600; color: #059669;">
                                ${{ number_format($product->price) }}
                            </td>
                            <td style="padding: 1rem 1.5rem;">
                                <div style="display: flex; gap: 12px; align-items: center;">
                                    <!-- Edit Button -->
                                    <a href="{{ route('products.edit', $product->slug) }}"
                                        style="color: #0e76de; font-size: 18px; text-decoration: none;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Delete Button (Form) -->
                                    <form action="{{ route('products.destroy', $product->slug) }}" method="POST"
                                        onsubmit="return confirm('ဒီပစ္စည်းကို ဖျက်ပစ်ဖို့ သေချာပါသလား?')"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background: none; border: none; color: #ef4444; font-size: 18px; cursor: pointer; padding: 0;"
                                            title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

