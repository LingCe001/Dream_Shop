<div class="modal fade" id="rejectModal{{ $order->ID }}" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('orders.reject', $order) }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Reject {{ $order->InvoiceNo }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">Stock will be restored. Customer will be notified.</p>
                <label class="form-label">Reason (optional)</label>
                <textarea name="StaffNote" class="form-control" rows="2"
                          placeholder="Payment not received / wrong amount..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Reject order</button>
            </div>
        </form>
    </div>
</div>
