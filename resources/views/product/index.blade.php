@extends('layout.backend')

@section('title', 'Products')

@section('content')
@php
    $canManage = auth()->user()->hasLevel(['admin', 'manager']);
    $isSales = auth()->user()->isSales();
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">Products</h1>
        @if($isSales)
            <p class="text-muted mb-0">View only — check stock levels and message manager/admin if low</p>
        @endif
    </div>
    @if($canManage)
    <a class="btn btn-primary" href="{{ route('product.create') }}">
        <i class="fas fa-plus me-1"></i> New Product
    </a>
    @endif
</div>

@if($isSales)
@php $lowCount = $products->filter(fn ($p) => $p->isLowStock())->count(); @endphp
@if($lowCount > 0)
<div class="alert alert-warning d-flex align-items-center mb-3">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <div>
        <strong>{{ $lowCount }} product(s)</strong> are low stock (qty below 5).
        Use <strong>Message</strong> to ask manager/admin to add more.
    </div>
</div>
@endif
@endif

<div class="card shadow">
    <div class="card-body">
        <table id="myTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Barcode</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Price</th>
                    <th width="{{ $canManage ? 260 : 220 }}">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                @php $isLow = $product->isLowStock(); @endphp
                <tr class="{{ $isLow ? 'low-stock-row' : '' }}">
                    <td class="text-center">
                        <div class="thumb-frame">
                            @if($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->Name }}">
                            @else
                                <i class="fas fa-image text-muted"></i>
                            @endif
                        </div>
                    </td>
                    <td class="{{ $isLow ? 'text-white fw-semibold' : '' }}">{{ $product->Name }}</td>
                    <td class="{{ $isLow ? 'text-white' : '' }}">{{ $product->category->Name ?? '—' }}</td>
                    <td>
                        <code class="{{ $isLow ? 'text-white' : '' }}">{{ $product->Barcode ?: '—' }}</code>
                    </td>
                    <td>
                        <span class="badge {{ $isLow ? 'bg-light text-danger' : ($product->Qty > 0 ? 'bg-success' : 'bg-danger') }}">
                            {{ $product->Qty }}
                        </span>
                    </td>
                    <td>
                        @if($isLow)
                            <span class="low-stock-msg">need more stock now</span>
                        @else
                            <span class="{{ $isLow ? 'text-white' : 'text-success' }} small">OK</span>
                        @endif
                    </td>
                    <td class="{{ $isLow ? 'text-white' : '' }}">${{ number_format($product->Price, 2) }}</td>
                    <td>
                        <a class="btn btn-info btn-sm" href="{{ route('product.show', $product) }}">View</a>

                        @if($canManage)
                            <a class="btn btn-warning btn-sm" href="{{ route('product.edit', $product) }}">Edit</a>
                            <form action="{{ route('product.destroy', $product) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        @endif

                        @if($isSales && $isLow)
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#msgModal"
                                    data-product-id="{{ $product->ID }}"
                                    data-product-name="{{ $product->Name }}"
                                    data-product-qty="{{ $product->Qty }}">
                                <i class="fas fa-envelope me-1"></i> Message
                            </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($isSales)
{{-- Message manager/admin modal --}}
<div class="modal fade" id="msgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('stock-messages.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="product_id" id="msg_product_id">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-envelope me-1"></i> Message Manager / Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Product: <strong id="msg_product_name">—</strong><br>
                    Current qty: <strong id="msg_product_qty">—</strong>
                </p>
                <label class="form-label">Message</label>
                <textarea name="Message" id="msg_text" class="form-control" rows="3"
                          placeholder="Please add more stock..."></textarea>
                <div class="form-text">Manager and admin will see this request.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-paper-plane me-1"></i> Send Message
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
$(function () {
    new DataTable('#myTable');

    var modal = document.getElementById('msgModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            var id = btn.getAttribute('data-product-id');
            var name = btn.getAttribute('data-product-name');
            var qty = btn.getAttribute('data-product-qty');
            document.getElementById('msg_product_id').value = id;
            document.getElementById('msg_product_name').textContent = name;
            document.getElementById('msg_product_qty').textContent = qty;
            document.getElementById('msg_text').value =
                'Please add more stock for "' + name + '" (current qty: ' + qty + ').';
        });
    }
});
</script>
@endpush
