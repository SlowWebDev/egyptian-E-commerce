@extends('admin.layouts.admin')

@section('title', 'Archived Orders')
@section('description', 'View archived orders history')

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Archived Orders</h2>
            <p class="admin-page-description">Historical records of old orders</p>
        </div>
        <div class="admin-flex-start admin-gap-4">
            <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary">
                <i class="fas fa-arrow-left"></i>
                <span class="ml-2">All Orders</span>
            </a>
        </div>
    </div>

    {{-- Stats Card --}}
    <div class="admin-card mb-6 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-sm">Total Archived Orders</p>
                <h3 class="text-3xl font-bold text-white">{{ $total }}</h3>
            </div>
            <div class="w-16 h-16 rounded-full bg-gray-500/20 flex items-center justify-center text-gray-500">
                <i class="fas fa-archive text-2xl"></i>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="admin-card mb-6">
        <form action="{{ route('admin.orders.archived') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name, email, phone..." class="admin-input">
            </div>
            <div class="w-full md:w-48">
                <select name="status" class="admin-input" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Canceled</option>
                </select>
            </div>
            <button type="submit" class="admin-btn-primary">
                <i class="fas fa-search"></i>
                <span class="ml-2">Search</span>
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.orders.archived') }}" class="admin-btn-secondary">
                    <i class="fas fa-times"></i>
                    <span class="ml-2">Clear</span>
                </a>
            @endif
        </form>
    </div>

    <div class="admin-card">
        <div class="admin-table-container">
            <table class="admin-main-table">
                <thead>
                    <tr>
                        <th class="admin-table-header">Original ID</th>
                        <th class="admin-table-header">Customer</th>
                        <th class="admin-table-header">Items</th>
                        <th class="admin-table-header">Total</th>
                        <th class="admin-table-header">Status</th>
                        <th class="admin-table-header">Order Date</th>
                        <th class="admin-table-header">Archived Date</th>
                    </tr>
                </thead>
                <tbody class="admin-table-body">
                    @forelse($orders as $order)
                        <tr class="admin-table-row">
                            <td class="admin-table-cell">
                                <span class="font-mono text-gray-400">#{{ $order->original_order_id }}</span>
                            </td>
                            <td class="admin-table-cell">
                                <div class="flex flex-col">
                                    <span class="font-medium text-white">{{ $order->first_name }} {{ $order->last_name }}</span>
                                    <span class="text-xs text-gray-400">{{ $order->email }}</span>
                                    <span class="text-xs text-gray-400">{{ $order->phone }}</span>
                                    @if($order->governorate)
                                        <span class="text-xs text-blue-400">📍 {{ $order->governorate }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="admin-table-cell">
                                <div class="flex flex-col">
                                    <span class="text-white">{{ $order->product_title }}</span>
                                    <span class="text-xs text-gray-400">Qty: {{ $order->quantity }}</span>
                                </div>
                            </td>
                            <td class="admin-table-cell">
                                <span class="font-semibold text-white">EGP {{ number_format($order->total) }}</span>
                            </td>
                            <td class="admin-table-cell">
                                @php
                                    $statusClasses = [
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
                                {{ $order->order_created_at ? $order->order_created_at->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="admin-table-cell text-gray-400">
                                {{ $order->archived_at ? $order->archived_at->format('M d, Y') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-table-cell text-center py-8">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-3"></i>
                                    <p>No archived orders found</p>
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
