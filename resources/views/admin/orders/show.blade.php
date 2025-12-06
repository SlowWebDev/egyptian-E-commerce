@extends('admin.layouts.admin')

@section('title', 'Order #' . $order->id)
@section('description', 'View order details')

@section('content')
    <div class="admin-page-header">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="admin-page-title">Order #{{ $order->id }}</h2>
                @php
                    $statusClasses = [
                        'new' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                        'processing' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                        'delivered' => 'bg-green-500/10 text-green-500 border-green-500/20',
                        'canceled' => 'bg-red-500/10 text-red-500 border-red-500/20',
                    ];
                    $class = $statusClasses[$order->status] ?? 'bg-gray-500/10 text-gray-500 border-gray-500/20';

                    $governorates = config('governorates.egypt', []);
                    $governorateAr = $order->governorate ? ($governorates[$order->governorate] ?? $order->governorate) : null;
                    
                    $waText = "*طلب جديد رقم #{$order->id}*\n";
                    $waText .= "==================\n\n";
                    $waText .= "*العميل:* {$order->first_name} {$order->last_name}\n";
                    $waText .= "*الإيميل:* {$order->email}\n";
                    $waText .= "*الموبايل:* {$order->phone}\n";
                    if ($governorateAr) {
                        $waText .= "*المحافظة:* {$governorateAr}\n";
                    }
                    $waText .= "*العنوان:* {$order->address}\n\n";
                    $waText .= "==================\n";
                    $waText .= "*المنتجات:*\n\n";
                    $itemNum = 1;
                    foreach ($items as $it) {
                        $itemTotal = $it->price * $it->qty;
                        $waText .= "{$itemNum}. *{$it->title}*\n";
                        $waText .= "   الكمية: {$it->qty}\n";
                        $waText .= "   السعر: {$it->price} جنيه\n";
                        $waText .= "   الإجمالي: {$itemTotal} جنيه\n\n";
                        $itemNum++;
                    }
                    $waText .= "==================\n";
                    $waText .= "*المبلغ الإجمالي: {$order->total} جنيه*\n";
                    $waText .= "==================\n\n";
                    $waText .= "التاريخ: " . $order->created_at->format('Y-m-d H:i A');
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-medium border {{ $class }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <p class="admin-page-description">
                Placed on {{ $order->created_at->format('F d, Y \\a\\t H:i') }}
            </p>
        </div>
        <div class="admin-flex-start admin-gap-4">
            <a href="https://wa.me/?text={{ urlencode($waText) }}" target="_blank" class="admin-btn-primary">
                <i class="fab fa-whatsapp"></i>
                <span>Send to WhatsApp</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="admin-btn-secondary">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Orders</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Order Items & Status --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Order Items --}}
            <div class="admin-card">
                <h3 class="text-lg font-semibold text-white mb-4">Order Items</h3>
                <div class="admin-table-container">
                    <table class="admin-main-table">
                        <thead>
                            <tr>
                                <th class="admin-table-header">Product</th>
                                <th class="admin-table-header text-right">Price</th>
                                <th class="admin-table-header text-center">Qty</th>
                                <th class="admin-table-header text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="admin-table-body">
                            @foreach($items as $item)
                                <tr class="admin-table-row">
                                    <td class="admin-table-cell">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded bg-gray-700 flex items-center justify-center text-gray-500">
                                                <i class="fas fa-box"></i>
                                            </div>
                                            <div>
                                                <div class="text-white font-medium">{{ $item->title }}</div>
                                                <div class="text-xs text-gray-400">{{ $item->product_slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="admin-table-cell text-right">
                                        EGP {{ number_format($item->price) }}
                                    </td>
                                    <td class="admin-table-cell text-center">
                                        {{ $item->qty }}
                                    </td>
                                    <td class="admin-table-cell text-right font-medium text-white">
                                        EGP {{ number_format($item->price * $item->qty) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-gray-700">
                                <td colspan="3" class="px-6 py-4 text-right text-gray-400">Subtotal</td>
                                <td class="px-6 py-4 text-right text-white font-medium">EGP
                                    {{ number_format($order->total) }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-gray-400">Shipping</td>
                                <td class="px-6 py-4 text-right text-white font-medium">Free</td>
                            </tr>
                            <tr class="bg-gray-800/50">
                                <td colspan="3" class="px-6 py-4 text-right text-white font-bold text-lg">Total</td>
                                <td class="px-6 py-4 text-right text-white font-bold text-lg">EGP
                                    {{ number_format($order->total) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Update Status --}}
            <div class="admin-card">
                <h3 class="text-lg font-semibold text-white mb-4">Update Status</h3>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST"
                    class="flex flex-col sm:flex-row gap-4 items-end">
                    @csrf
                    @method('PATCH')
                    <div class="w-full sm:w-64">
                        <label class="admin-label">Order Status</label>
                        <select name="status" class="admin-input">
                            <option value="new" {{ $order->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered
                            </option>
                            <option value="canceled" {{ $order->status === 'canceled' ? 'selected' : '' }}>Canceled</option>
                        </select>
                    </div>
                    <button type="submit" class="admin-btn-primary w-full sm:w-auto">
                        <i class="fas fa-save"></i>
                        <span class="ml-2">Update Status</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Right Column: Customer Details --}}
        <div class="space-y-6">
            {{-- Customer Info --}}
            <div class="admin-card">
                <h3 class="text-lg font-semibold text-white mb-4">Customer Details</h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 flex-shrink-0">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Name</p>
                            <p class="text-white font-medium">{{ $order->first_name }} {{ $order->last_name }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 flex-shrink-0">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Email</p>
                            <a href="mailto:{{ $order->email }}"
                                class="text-blue-400 hover:text-blue-300 transition-colors break-all">
                                {{ $order->email }}
                            </a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 flex-shrink-0">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Phone</p>
                            <a href="tel:{{ $order->phone }}" class="text-blue-400 hover:text-blue-300 transition-colors">
                                {{ $order->phone }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Shipping Address --}}
            <div class="admin-card">
                <h3 class="text-lg font-semibold text-white mb-4">Shipping Address</h3>
                <div class="space-y-3">
                    @if($order->governorate)
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 flex-shrink-0">
                                <i class="fas fa-city"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Governorate</p>
                                <p class="text-white font-medium">{{ $order->governorate }}</p>
                            </div>
                        </div>
                    @endif
                    <div class="flex items-start gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 flex-shrink-0">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Address</p>
                            <p class="text-white leading-relaxed">{{ $order->address }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Additional Info --}}
            <div class="admin-card">
                <h3 class="text-lg font-semibold text-white mb-4">Additional Info</h3>
                <div class="space-y-4">
                    @if($order->message)
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Order Message</p>
                            <div class="bg-gray-800 p-3 rounded-lg text-sm text-gray-300">
                                {{ $order->message }}
                            </div>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs text-gray-400">IP Address</p>
                        <p class="text-white font-mono text-sm">{{ $order->source_ip }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Fingerprint</p>
                        <p class="text-white font-mono text-xs break-all">{{ $order->fingerprint }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection