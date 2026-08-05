@extends('layout.backend')

@section('title', 'Create Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mt-2">Create Product</h1>
    <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow col-lg-8">
    <div class="card-body">
        <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="Name" class="form-control" value="{{ old('Name') }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="Category" class="form-select" required>
                        <option value="">Select category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->ID }}" @selected(old('Category') == $cat->ID)>{{ $cat->Name }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Image will be stored in public/img/{CategoryName}/</div>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Qty <span class="text-danger">*</span></label>
                    <input type="number" name="Qty" class="form-control" value="{{ old('Qty', 0) }}" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="Price" class="form-control" value="{{ old('Price') }}" min="0" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Barcode</label>
                <input type="text" name="Barcode" class="form-control" value="{{ old('Barcode') }}"
                       placeholder="Leave empty to auto-generate (e.g. DSP00000001)" maxlength="32">
                <div class="form-text">Auto-generated if empty. Used for scanning on the Sale page.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Image (Imgae)</label>
                <input type="file" name="Imgae" id="Imgae" class="form-control" accept="image/*">
                <div id="preview" class="img-preview-frame mt-3 d-none">
                    <img id="previewImg" src="#" alt="Preview">
                </div>
            </div>
            <button type="submit" class="btn btn-success">Save Product</button>
            <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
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
