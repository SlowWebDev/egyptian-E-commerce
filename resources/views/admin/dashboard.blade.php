@extends('admin.layouts.admin')

@section('title', 'Dashboard Overview')
@section('description', 'Welcome back overview of your website management system')

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Dashboard</h2>
            <p class="admin-page-description">Overview of your website management system</p>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-icon admin-stat-icon-blue">
                <i class="fas fa-couch"></i>
            </div>
            <div class="admin-stat-content">
                <div class="admin-stat-value">{{ $productsCount }}</div>
                <div class="admin-stat-label">Total Products</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon admin-stat-icon-amber">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="admin-stat-content">
                <div class="admin-stat-value">{{ $ordersCount }}</div>
                <div class="admin-stat-label">Total Orders</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon admin-stat-icon-emerald">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="admin-stat-content">
                <div class="admin-stat-value">{{ $messagesCount }}</div>
                <div class="admin-stat-label">New Messages</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <a href="{{ route('admin.settings.index') }}" class="block hover:opacity-90 transition-opacity">
                <div class="admin-stat-icon bg-purple-600">
                    <i class="fas fa-cog"></i>
                </div>
                <div class="admin-stat-content">
                    <div class="admin-stat-label">Quick Access</div>
                    <div class="text-lg font-semibold text-white mt-1">Site Settings</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('admin.products.create') }}" class="admin-card hover:border-blue-500 transition-all group">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center group-hover:bg-blue-500/30 transition-colors">
                    <i class="fas fa-plus text-blue-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-white font-semibold">Add Product</h3>
                    <p class="text-gray-400 text-sm">Create new product</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="admin-card hover:border-amber-500 transition-all group">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full bg-amber-500/20 flex items-center justify-center group-hover:bg-amber-500/30 transition-colors">
                    <i class="fas fa-shopping-bag text-amber-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-white font-semibold">View Orders</h3>
                    <p class="text-gray-400 text-sm">Manage customer orders</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.settings.index') }}" class="admin-card hover:border-green-500 transition-all group">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center group-hover:bg-green-500/30 transition-colors">
                    <i class="fas fa-cog text-green-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-white font-semibold">Site Settings</h3>
                    <p class="text-gray-400 text-sm">Configure your site</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Recent Activity Section -->
    <div class="grid grid-cols-1 gap-8">
        <!-- Recent Products -->
        <div class="admin-card">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <h2 class="text-xl font-semibold text-white">Recent Products</h2>
                <a href="{{ route('admin.products.index') }}" class="admin-btn-primary">
                    <i class="fas fa-list mr-2"></i>
                    <span>View All Products</span>
                </a>
            </div>

            <div class="space-y-4">
                @forelse($recentProducts as $product)
                    <div class="bg-gray-800/50 rounded-lg p-4 hover:bg-gray-700/50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="flex-shrink-0 h-12 w-12">
                                <img class="h-12 w-12 rounded-lg object-cover" src="{{ Storage::url($product->image) }}"
                                    alt="{{ $product->title }}">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-medium text-white mb-1 truncate">{{ $product->title }}</h3>
                                <p class="text-sm text-gray-400 truncate">{{ Str::limit($product->description, 60) }}</p>
                                <div class="flex items-center mt-2 flex-wrap gap-2">
                                    <span
                                        class="admin-badge {{ $product->status === 'published' ? 'admin-status-published' : 'admin-status-draft' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        <i class="far fa-clock mr-1"></i>
                                        {{ $product->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                            <a href="{{ route('admin.products.edit', $product) }}" class="admin-btn-secondary !px-3 !py-2">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-folder-open text-4xl mb-3"></i>
                        <p class="text-lg">No products found</p>
                        <a href="{{ route('admin.products.create') }}" class="admin-btn-primary mt-4 inline-flex">
                            <i class="fas fa-plus mr-2"></i>
                            Add Your First Product
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection