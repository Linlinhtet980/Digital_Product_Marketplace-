@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="dashboard-container" style="padding: 2.5rem;">
        <div class="welcome-header" style="margin-bottom: 3rem;">
            <h1 style="color: #1e293b; font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">Welcome Back, Admin!
            </h1>
            <p style="color: #64748b; font-size: 1.1rem;">Here's what's happening in your marketplace today.</p>
        </div>

        <div class="stats-grid"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
            <!-- Card 1: Total Products -->
            <div class="stat-card"
                style="background: white; border-radius: 20px; padding: 1.5rem 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 1.5rem; border: 1px solid #f1f5f9; transition: transform 0.3s ease;">
                <div
                    style="background: #eff6ff; color: #3b82f6; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <span
                        style="color: #64748b; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Total
                        Products</span>
                    <h2 style="color: #1e293b; font-size: 2rem; margin: 0; font-weight: 800;">{{ $totalProducts }}</h2>
                </div>
            </div>

            <!-- Card 2: Total Categories -->
            <div class="stat-card"
                style="background: white; border-radius: 20px; padding: 1.5rem 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 1.5rem; border: 1px solid #f1f5f9; transition: transform 0.3s ease;">
                <div
                    style="background: #fdf2f8; color: #db2777; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <i class="fas fa-tags"></i>
                </div>
                <div>
                    <span
                        style="color: #64748b; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Categories</span>
                    <h2 style="color: #1e293b; font-size: 2rem; margin: 0; font-weight: 800;">{{ $totalCategories }}</h2>
                </div>
            </div>

            <!-- Card 3: Active Status (Mock) -->
            <div class="stat-card"
                style="background: white; border-radius: 20px; padding: 1.5rem 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 1.5rem; border: 1px solid #f1f5f9; transition: transform 0.3s ease;">
                <div
                    style="background: #f0fdf4; color: #16a34a; width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <span
                        style="color: #64748b; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Status</span>
                    <h2 style="color: #1e293b; font-size: 2rem; margin: 0; font-weight: 800;">Online</h2>
                </div>
            </div>
        </div>

        <!-- Recent Activity Placeholder -->
        <div
            style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
            <h3 style="color: #1e293b; margin-bottom: 1.5rem; font-size: 1.25rem;">Quick Actions</h3>
            <div style="display: flex; gap: 1rem;">
                <a href="{{ route('products.create') }}"
                    style="background: #0e76de; color: white; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600; transition: background 0.3s;">
                    <i class="fas fa-plus"></i> Upload New Product
                </a>
                <a href="{{ route('products.index') }}"
                    style="background: #f8fafc; color: #1e293b; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600; border: 1px solid #e2e8f0;">
                    <i class="fas fa-list"></i> View All Products
                </a>
            </div>
        </div>

        <div
            style="background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; margin-top: 2rem;">
            <h3 style="color: #1e293b; margin-bottom: 1.5rem; font-size: 1.25rem;">Recent Products</h3>
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <th style="padding: 1rem; color: #64748b; font-weight: 600;">Product</th>
                            <th style="padding: 1rem; color: #64748b; font-weight: 600;">Category</th>
                            <th style="padding: 1rem; color: #64748b; font-weight: 600;">Price</th>
                            <th style="padding: 1rem; color: #64748b; font-weight: 600;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProducts as $product)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 1rem; font-weight: 500;">{{ $product->title }}</td>
                                <td style="padding: 1rem;"><span
                                        style="background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-size: 12px;">{{ $product->category->name }}</span>
                                </td>
                                <td style="padding: 1rem;">{{ number_format($product->price) }} MMK</td>
                                <td style="padding: 1rem; color: #94a3b8; font-size: 13px;">
                                    {{ $product->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <style>
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection