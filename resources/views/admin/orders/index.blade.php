@extends('admin.layouts.admin')

@section('title', 'Orders Management')
@section('description', 'Manage customer orders')

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Orders</h2>
            <p class="admin-page-description">Manage and track customer orders</p>
        </div>
        <div class="admin-flex-start admin-gap-4">
            <a href="{{ route('admin.orders.archived') }}" class="admin-btn-secondary">
                <i class="fas fa-archive"></i>
                <span>Archived</span>
            </a>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <a href="{{ route('admin.orders.new') }}" class="admin-card p-4 hover:scale-105 transition-transform cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">New</p>
                    <h3 class="text-2xl font-bold text-white">{{ $countsByStatus['new'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-yellow-500/20 flex items-center justify-center text-yellow-500">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.orders.processing') }}" class="admin-card p-4 hover:scale-105 transition-transform cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Processing</p>
                    <h3 class="text-2xl font-bold text-white">{{ $countsByStatus['processing'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-500">
                    <i class="fas fa-cog"></i>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.orders.delivered') }}" class="admin-card p-4 hover:scale-105 transition-transform cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Delivered</p>
                    <h3 class="text-2xl font-bold text-white">{{ $countsByStatus['delivered'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center text-green-500">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        </a>
        <a href="{{ route('admin.orders.canceled') }}" class="admin-card p-4 hover:scale-105 transition-transform cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Canceled</p>
                    <h3 class="text-2xl font-bold text-white">{{ $countsByStatus['canceled'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-red-500/20 flex items-center justify-center text-red-500">
                    <i class="fas fa-ban"></i>
                </div>
            </div>
        </a>
        <div class="admin-card p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total</p>
                    <h3 class="text-2xl font-bold text-white">{{ $orders->total() }}</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-500">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="admin-card mb-6">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name, email, phone or order ID..." class="admin-input">
            </div>
            <div class="w-full md:w-48">
                <select name="status" class="admin-input" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Canceled</option>
                </select>
            </div>
            <button type="submit" class="admin-btn-primary">
                <i class="fas fa-search"></i>
                <span class="hidden md:inline ml-2">Search</span>
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary">
                    <i class="fas fa-times"></i>
                    <span class="hidden md:inline ml-2">Clear</span>
                </a>
            @endif
        </form>
    </div>

    <div class="admin-card">
        <div class="admin-table-container">
            <table class="admin-main-table">
                <thead>
                    <tr>
                        <th class="admin-table-header">Order ID</th>
                        <th class="admin-table-header">Customer</th>
                        <th class="admin-table-header">Items</th>
                        <th class="admin-table-header">Total</th>
                        <th class="admin-table-header">Status</th>
                        <th class="admin-table-header">Date</th>
                        <th class="admin-table-header">Actions</th>
                    </tr>
                </thead>
                <tbody class="admin-table-body">
                    @forelse($orders as $order)
                        <tr class="admin-table-row">
                            <td class="admin-table-cell">
                                <span class="font-mono text-gray-400">#{{ $order->id }}</span>
                            </td>
                            <td class="admin-table-cell">
                                <div class="flex flex-col">
                                    <span class="font-medium text-white">{{ $order->first_name }} {{ $order->last_name }}</span>
                                    <span class="text-xs text-gray-400">{{ $order->email }}</span>
                                    <span class="text-xs text-gray-400">{{ $order->phone }}</span>
                                </div>
                            </td>
                            <td class="admin-table-cell">
                                <div class="flex flex-col">
                                    <span class="text-white">{{ $order->product_title }}</span>
                                    @if($order->quantity > 1)
                                        <span class="text-xs text-gray-400">+ {{ $order->quantity - 1 }} other items</span>
                                    @endif
                                </div>
                            </td>
                            <td class="admin-table-cell">
                                <span class="font-semibold text-white">EGP {{ number_format($order->total) }}</span>
                            </td>
                            <td class="admin-table-cell">
                                @php
                                    $statusClasses = [
                                        'new' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                        'processing' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                        'delivered' => 'bg-green-500/10 text-green-500 border-green-500/20',
                                        'canceled' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                    ];
                                    $class = $statusClasses[$order->status] ?? 'bg-gray-500/10 text-gray-500 border-gray-500/20';
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium border {{ $class }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="admin-table-cell text-gray-400">
                                {{ $order->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="admin-table-cell">
                                <div class="admin-table-actions">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="admin-btn-secondary"
                                        title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-table-cell text-center py-8">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-3"></i>
                                    <p>No orders found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
@endsection