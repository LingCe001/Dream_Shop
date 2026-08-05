@extends('layout.backend')

@section('title', 'Edit Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mt-2">Edit Product</h1>
    <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow col-lg-8">
    <div class="card-body">
        <form method="POST" action="{{ route('product.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="Name" class="form-control" value="{{ old('Name', $product->Name) }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="Category" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->ID }}"
                                @selected(old('Category', $product->Category) == $cat->ID)>{{ $cat->Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Qty <span class="text-danger">*</span></label>
                    <input type="number" name="Qty" class="form-control"
                           value="{{ old('Qty', $product->Qty) }}" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="Price" class="form-control"
                           value="{{ old('Price', $product->Price) }}" min="0" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Barcode</label>
                <input type="text" name="Barcode" class="form-control"
                       value="{{ old('Barcode', $product->Barcode) }}" maxlength="32">
                <div class="form-text">Used for scanning on the Sale page. Keep unique.</div>
                @if($product->Barcode)
                <div class="barcode-box mt-2 p-2 border rounded bg-white text-center d-inline-block">
                    <svg id="edit-product-barcode"></svg>
                </div>
                @endif
            </div>
            <div class="mb-3">
                <label class="form-label">Image (leave empty to keep current)</label>
                @if($product->imageUrl())
                    <div class="img-preview-frame mb-2">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->Name }}">
                    </div>
                @endif
                <input type="file" name="Imgae" id="Imgae" class="form-control" accept="image/*">
                <div id="preview" class="img-preview-frame mt-3 d-none">
                    <img id="previewImg" src="#" alt="Preview">
                </div>
            </div>
            <button type="submit" class="btn btn-success">Update Product</button>
            <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@if($product->Barcode)
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
JsBarcode('#edit-product-barcode', @json($product->Barcode), {
    format: 'CODE128',
    displayValue: true,
    height: 50,
    margin: 6,
    width: 2,
    fontSize: 12
});
</script>
@endif
<script>
document.getElementById('Imgae')?.addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    const img = document.getElementById('previewImg');
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            img.src = ev.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>
@endpush
