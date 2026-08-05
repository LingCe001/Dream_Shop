@extends('layout.backend')

@section('title', 'Sale')

@section('content')
@php $isSales = auth()->user()->isSales(); @endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">Sale Page</h1>
        <p class="text-muted mb-0">Record a sale (admin · sales · manager)</p>
    </div>
    @if(!$isSales)
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-store me-1"></i> Back to Shop
    </a>
    @else
    <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-box me-1"></i> View Products
    </a>
    @endif
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">New Sale</div>
            <div class="card-body">
                @if($selectedProduct)
                <div class="product-detail-frame mx-auto mb-3" style="max-width: 200px;" id="sale-preview-frame">
                    @if($selectedProduct->imageUrl())
                        <img src="{{ $selectedProduct->imageUrl() }}" alt="{{ $selectedProduct->Name }}" id="sale-preview-img">
                    @else
                        <div class="product-img-placeholder" id="sale-preview-placeholder">
                            <i class="fas fa-image fa-2x"></i>
                        </div>
                    @endif
                </div>
                <p class="text-center small text-muted mb-3" id="sale-preview-caption">
                    {{ $selectedProduct->Name }}
                    @if($selectedProduct->category?->Description)
                        — {{ $selectedProduct->category->Description }}
                    @endif
                </p>
                @else
                <div class="product-detail-frame mx-auto mb-3 d-none" style="max-width: 200px;" id="sale-preview-frame">
                    <img src="" alt="" id="sale-preview-img" class="d-none">
                    <div class="product-img-placeholder" id="sale-preview-placeholder">
                        <i class="fas fa-image fa-2x"></i>
                    </div>
                </div>
                <p class="text-center small text-muted mb-3 d-none" id="sale-preview-caption"></p>
                @endif

                <form method="POST" action="{{ route('sale.store') }}" id="sale-form">
                    @csrf

                    {{-- Barcode scan (USB scanners type + Enter) --}}
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-barcode me-1"></i> Scan barcode
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-qrcode"></i></span>
                            <input type="text"
                                   id="barcode_scan"
                                   class="form-control"
                                   placeholder="Scan or type barcode then Enter"
                                   autocomplete="off"
                                   autofocus>
                            <button type="button" class="btn btn-outline-secondary" id="btn-clear-scan" title="Clear">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="form-text">Scan with a barcode reader, or type code and press Enter. You can still use the list below.</div>
                        <div id="scan-feedback" class="small mt-1 d-none"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Product <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-select" required>
                            <option value="">Select product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->ID }}"
                                        data-price="{{ $product->Price }}"
                                        data-qty="{{ $product->Qty }}"
                                        data-name="{{ $product->Name }}"
                                        data-barcode="{{ $product->Barcode }}"
                                        data-image="{{ $product->imageUrl() ?? '' }}"
                                        data-desc="{{ $product->category->Description ?? '' }}"
                                        @selected(old('product_id', $selectedProductId) == $product->ID)>
                                    {{ $product->Name }}
                                    @if($product->Barcode) [{{ $product->Barcode }}] @endif
                                    (Qty: {{ $product->Qty }}) — ${{ number_format($product->Price, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" name="Qty" id="Qty" class="form-control"
                               value="{{ old('Qty', 1) }}" min="1" required>
                        <div class="form-text">Available: <span id="available">—</span></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unit Price</label>
                        <input type="text" id="unit_price" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea id="product_desc" class="form-control" rows="2" readonly
                                  placeholder="Category description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <input type="text" id="total_price" class="form-control fw-bold" readonly>
                    </div>
                    <button type="submit" class="btn btn-success w-100" @disabled($products->isEmpty())>
                        <i class="fas fa-cash-register me-1"></i> Complete Sale
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between">
                <span>Recent Sales</span>
                <a href="{{ route('sale.history') }}" class="btn btn-sm btn-outline-primary">Full History</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Sold By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $sale)
                        <tr>
                            <td>{{ $sale->ProductName }}</td>
                            <td>{{ $sale->Qty }}</td>
                            <td>${{ number_format($sale->TotalPrice, 2) }}</td>
                            <td>{{ $sale->SoldByName }}</td>
                            <td>{{ $sale->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">No sales yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectedOption() {
    var sel = document.getElementById('product_id');
    return sel.options[sel.selectedIndex];
}

function updateSaleCalc() {
    var opt = selectedOption();
    var price = parseFloat(opt.dataset.price || 0);
    var avail = opt.dataset.qty || '—';
    var qty = parseInt(document.getElementById('Qty').value || 0, 10);
    var desc = opt.dataset.desc || '';
    document.getElementById('available').textContent = avail;
    document.getElementById('unit_price').value = price ? ('$' + price.toFixed(2)) : '';
    document.getElementById('total_price').value = price ? ('$' + (price * qty).toFixed(2)) : '';
    document.getElementById('product_desc').value = desc;
}

function showScanFeedback(msg, ok) {
    var el = document.getElementById('scan-feedback');
    el.classList.remove('d-none', 'text-success', 'text-danger');
    el.classList.add(ok ? 'text-success' : 'text-danger');
    el.textContent = msg;
}

function selectProductByBarcode(code) {
    code = (code || '').trim();
    if (!code) return false;

    var sel = document.getElementById('product_id');
    var found = null;
    for (var i = 0; i < sel.options.length; i++) {
        var bc = (sel.options[i].dataset.barcode || '').trim();
        if (bc && bc.toLowerCase() === code.toLowerCase()) {
            found = sel.options[i];
            break;
        }
    }

    if (!found) {
        showScanFeedback('No product found for barcode: ' + code, false);
        return false;
    }

    sel.value = found.value;
    updateSaleCalc();
    showScanFeedback('Selected: ' + (found.dataset.name || found.text) + ' (' + code + ')', true);
    document.getElementById('Qty').focus();
    document.getElementById('Qty').select();
    return true;
}

document.getElementById('product_id')?.addEventListener('change', updateSaleCalc);
document.getElementById('Qty')?.addEventListener('input', updateSaleCalc);

var scanInput = document.getElementById('barcode_scan');
scanInput?.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault(); // do not submit the sale form
        selectProductByBarcode(this.value);
        this.select();
    }
});

document.getElementById('btn-clear-scan')?.addEventListener('click', function () {
    if (scanInput) {
        scanInput.value = '';
        scanInput.focus();
    }
    document.getElementById('scan-feedback')?.classList.add('d-none');
});

updateSaleCalc();
</script>
@endpush
