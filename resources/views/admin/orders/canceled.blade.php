@extends('admin.layouts.admin')

@section('title', 'Canceled Orders')
@section('description', 'View canceled orders')

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-page-title">Canceled Orders</h2>
            <p class="admin-page-description">Orders that were canceled or rejected</p>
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
                <p class="text-gray-400 text-sm">Total Canceled Orders</p>
                <h3 class="text-3xl font-bold text-white">{{ $total }}</h3>
            </div>
            <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center text-red-500">
                <i class="fas fa-ban text-2xl"></i>
            </div>
        </div>
    </div>

    {{-- Search Filter --}}
    <div class="admin-card mb-6">
        <form action="{{ route('admin.orders.canceled') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name, email, phone..." class="admin-input">
            </div>
            <button type="submit" class="admin-btn-primary">
                <i class="fas fa-search"></i>
                <span class="ml-2">Search</span>
            </button>
            @if(request('search'))
                <a href="{{ route('admin.orders.canceled') }}" class="admin-btn-secondary">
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
                        <th class="admin-table-header">Order ID</th>
                        <th class="admin-table-header">Customer</th>
                        <th class="admin-table-header">Items</th>
                        <th class="admin-table-header">Total</th>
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
                            <td class="admin-table-cell text-gray-400">
                                {{ $order->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="admin-table-cell">
                                <div class="flex gap-2 flex-wrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="admin-btn-secondary text-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Delete this order permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="admin-table-cell text-center py-8">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-3"></i>
                                    <p>No canceled orders found</p>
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
