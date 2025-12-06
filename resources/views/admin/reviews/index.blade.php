@extends('admin.layouts.admin')

@section('title', 'Reviews Management')

@section('content')
    <div class="admin-page-header">
        <div>
            <a href="{{ route('admin.products.index') }}" class="admin-back-link mb-3 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Products
            </a>
            <h1 class="admin-page-title">
                <i class="fas fa-star mr-3"></i>
                Reviews for: {{ $product->title }}
            </h1>
            <p class="admin-page-description">
                Manage customer reviews and ratings for this product
            </p>
        </div>
        <div>
            <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="admin-btn-secondary">
                <i class="fas fa-external-link-alt mr-2"></i>
                View Product Page
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="admin-stat-card">
            <div class="admin-stat-icon admin-stat-icon-blue">
                <i class="fas fa-comments"></i>
            </div>
            <div class="admin-stat-content">
                <div class="admin-stat-value">{{ $stats['total'] }}</div>
                <div class="admin-stat-label">Total Reviews</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon admin-stat-icon-emerald">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="admin-stat-content">
                <div class="admin-stat-value">{{ $stats['approved'] }}</div>
                <div class="admin-stat-label">Approved</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon admin-stat-icon-amber">
                <i class="fas fa-clock"></i>
            </div>
            <div class="admin-stat-content">
                <div class="admin-stat-value">{{ $stats['pending'] }}</div>
                <div class="admin-stat-label">Pending</div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon bg-yellow-500">
                <i class="fas fa-star"></i>
            </div>
            <div class="admin-stat-content">
                <div class="admin-stat-value">{{ $stats['avg_rating'] }}</div>
                <div class="admin-stat-label">Average Rating</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="admin-card mb-6">
        <form method="GET" action="{{ route('admin.reviews.index', $product) }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="admin-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="admin-input"
                        placeholder="Name or comment...">
                </div>

                <div>
                    <label class="admin-label">Rating</label>
                    <select name="rating" class="admin-input">
                        <option value="">All Ratings</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>
                                {{ $i }} {{ $i == 1 ? 'Star' : 'Stars' }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="admin-label">Status</label>
                    <select name="status" class="admin-input">
                        <option value="">All Status</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="admin-btn-primary flex-1">
                        <i class="fas fa-filter mr-2"></i>
                        Filter
                    </button>
                    <a href="{{ route('admin.reviews.index', $product) }}" class="admin-btn-secondary">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Reviews Table -->
    <div class="admin-table-container">
        @if($reviews->count() > 0)
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="admin-table-header">Customer</th>
                        <th class="admin-table-header">Product</th>
                        <th class="admin-table-header">Rating</th>
                        <th class="admin-table-header">Comment</th>
                        <th class="admin-table-header">Status</th>
                        <th class="admin-table-header">Date</th>
                        <th class="admin-table-header text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="admin-table-body">
                    @foreach($reviews as $review)
                        <tr class="admin-table-row hover:bg-gray-700/30">
                            <td class="admin-table-cell">
                                <div>
                                    <div class="text-white font-medium">{{ $review->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $review->created_at->format('M d, Y H:i') }}</div>
                                </div>
                            </td>
                            <td class="admin-table-cell">
                                @if($review->product)
                                    <a href="{{ route('products.show', $review->product->slug) }}" target="_blank"
                                        class="text-blue-400 hover:text-blue-300 flex items-center gap-1">
                                        {{ Str::limit($review->product->title, 30) }}
                                        <i class="fas fa-external-link-alt text-xs"></i>
                                    </a>
                                @else
                                    <span class="text-gray-500">Product Deleted</span>
                                @endif
                            </td>
                            <td class="admin-table-cell">
                                <div class="flex items-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }}"></i>
                                    @endfor
                                    <span class="text-gray-300 ml-2">({{ $review->rating }})</span>
                                </div>
                            </td>
                            <td class="admin-table-cell">
                                @if($review->comment)
                                    <div class="text-gray-300 max-w-md">
                                        {{ Str::limit($review->comment, 100) }}
                                    </div>
                                @else
                                    <span class="text-gray-500 italic">No comment</span>
                                @endif
                            </td>
                            <td class="admin-table-cell">
                                @if($review->status === 'approved')
                                    <span class="admin-badge bg-emerald-900 text-emerald-300">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Approved
                                    </span>
                                @elseif($review->status === 'pending')
                                    <span class="admin-badge bg-amber-900 text-amber-300">
                                        <i class="fas fa-clock mr-1"></i>
                                        Pending
                                    </span>
                                @else
                                    <span class="admin-badge bg-red-900 text-red-300">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="admin-table-cell text-gray-400 text-sm">
                                {{ $review->created_at->diffForHumans() }}
                            </td>
                            <td class="admin-table-cell">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Status Dropdown -->
                                    <div class="relative inline-block">
                                        <button type="button" onclick="toggleStatusMenu({{ $review->id }})"
                                            class="admin-btn-secondary px-3 py-1 text-xs">
                                            <i class="fas fa-edit mr-1"></i>
                                            Status
                                        </button>
                                        <div id="status-menu-{{ $review->id }}"
                                            class="hidden absolute right-0 mt-1 w-32 bg-gray-700 rounded-lg shadow-lg border border-gray-600 z-10">
                                            <button type="button" onclick="updateStatus({{ $review->id }}, 'approved')"
                                                class="block w-full text-left px-3 py-2 text-sm text-emerald-300 hover:bg-gray-600 rounded-t-lg">
                                                <i class="fas fa-check mr-1"></i> Approve
                                            </button>
                                            <button type="button" onclick="updateStatus({{ $review->id }}, 'pending')"
                                                class="block w-full text-left px-3 py-2 text-sm text-amber-300 hover:bg-gray-600">
                                                <i class="fas fa-clock mr-1"></i> Pending
                                            </button>
                                            <button type="button" onclick="updateStatus({{ $review->id }}, 'rejected')"
                                                class="block w-full text-left px-3 py-2 text-sm text-red-300 hover:bg-gray-600 rounded-b-lg">
                                                <i class="fas fa-times mr-1"></i> Reject
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Delete Button -->
                                    <form
                                        action="{{ route('admin.reviews.destroy', ['product' => $product, 'review' => $review]) }}"
                                        method="POST" onsubmit="return confirm('Are you sure you want to delete this review?')"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger px-3 py-1 text-xs">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="p-6 border-t border-gray-700">
                {{ $reviews->links() }}
            </div>
        @else
            <div class="admin-empty-state py-16">
                <i class="fas fa-comments text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-300 mb-2">No Reviews Found</h3>
                <p class="text-gray-400">
                    @if(request()->hasAny(['search', 'rating', 'status']))
                        Try adjusting your filters to see more results.
                    @else
                        Customer reviews will appear here once they start rating products.
                    @endif
                </p>
            </div>
        @endif
    </div>

    <script>
        function toggleStatusMenu(reviewId) {
            const menu = document.getElementById(`status-menu-${reviewId}`);
            // Close all other menus
            document.querySelectorAll('[id^="status-menu-"]').forEach(m => {
                if (m.id !== `status-menu-${reviewId}`) m.classList.add('hidden');
            });
            menu.classList.toggle('hidden');
        }

        // Close menus when clicking outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('button')) {
                document.querySelectorAll('[id^="status-menu-"]').forEach(m => m.classList.add('hidden'));
            }
        });

        async function updateStatus(reviewId, status) {
            try {
                const response = await fetch(`/admin/products/{{ $product->id }}/reviews/${reviewId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ status })
                });

                const data = await response.json();

                if (data.success) {
                    window.AdminPanel.toast.success(data.message);
                    setTimeout(() => location.reload(), 1000);
                } else {
                    window.AdminPanel.toast.error('Failed to update status');
                }
            } catch (error) {
                console.error('Error:', error);
                window.AdminPanel.toast.error('An error occurred');
            }
        }
    </script>
@endsection