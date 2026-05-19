@extends('layouts.customer')

@section('title', 'Welcome to Digital Marketplace')

@section('content')
<div class="hero-section" style="background: linear-gradient(135deg, #0e76de 0%, #1e3a8a 100%); color: white; padding: 100px 20px; text-align: center; border-radius: 0 0 50px 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 800; letter-spacing: -2px;">Your One-Stop Shop for <br> <span style="color: #60a5fa;">Digital Excellence</span></h1>
    <p style="font-size: 1.25rem; opacity: 0.9; max-width: 700px; margin: 0 auto 2.5rem; line-height: 1.6;">High-quality software, assets, and digital products curated just for you. Instant downloads, secure payments, and premium support.</p>
    <div class="hero-btns" style="display: flex; justify-content: center; gap: 20px;">
        <a href="#products" style="background: white; color: #0e76de; padding: 15px 35px; border-radius: 12px; font-weight: 700; text-decoration: none; transition: transform 0.2s;">Browse Products</a>
        <a href="{{ route('products.create') }}" style="background: rgba(255,255,255,0.1); color: white; border: 2px solid white; padding: 15px 35px; border-radius: 12px; font-weight: 700; text-decoration: none; backdrop-filter: blur(10px);">Sell with Us</a>
    </div>
</div>

<div id="products" class="featured-products" style="padding: 80px 20px; max-width: 1200px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px;">
        <div>
            <h2 style="font-size: 2.25rem; color: #1e293b; margin: 0;">Featured Products</h2>
            <div style="width: 60px; height: 5px; background: #0e76de; border-radius: 10px; margin-top: 10px;"></div>
        </div>
        <a href="#" style="color: #0e76de; font-weight: 600; text-decoration: none;">View All &rarr;</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
        @forelse (\App\Models\Product::latest()->limit(8)->get() as $product)
        <div class="product-card" style="background: white; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #f1f5f9; transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
            <div style="position: relative;">
                <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->title }}" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.9); padding: 5px 15px; border-radius: 50px; font-weight: 700; color: #0e76de; font-size: 14px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    ${{ number_format($product->price) }}
                </div>
            </div>
            <div style="padding: 25px;">
                <small style="color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 11px;">{{ $product->category->name ?? 'Digital' }}</small>
                <h3 style="color: #1e293b; margin: 10px 0; font-size: 1.25rem;">{{ Str::limit($product->title, 40) }}</h3>
                <p style="color: #64748b; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">{{ Str::limit($product->description, 80) }}</p>
                <a href="#" style="display: block; width: 100%; text-align: center; background: #f1f5f9; color: #1e293b; padding: 12px; border-radius: 12px; font-weight: 700; text-decoration: none; transition: background 0.2s;">View Details</a>
            </div>
        </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 100px; color: #64748b;">
                <p>No products found. Be the first to upload!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('styles')
<style>
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    .product-card:hover a {
        background: #0e76de !important;
        color: white !important;
    }
</style>
@endpush
