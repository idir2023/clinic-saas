@extends('layouts.app')
@section('title', 'Create Invoice')
@section('page-title', 'Create Invoice')
@section('page-subtitle', 'Generate a new invoice')
@section('content')
<div class="card-custom">
    <div class="card-header"><span>Invoice Details</span></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.billing.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Patient <span class="text-danger">*</span></label>
                    <select name="patient_id" class="form-select" required>
                        <option value="">Select Patient</option>
                        @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                </div>
                <div class="col-12">
                    <h6 class="fw-semibold border-bottom pb-2">Line Items</h6>
                </div>
            </div>
            <div class="table-responsive mb-3">
                <table class="table table-custom" id="itemsTable">
                    <thead>
                        <tr><th style="width: 40%;">Description</th><th style="width: 15%;">Quantity</th><th style="width: 20%;">Unit Price</th><th style="width: 20%;">Total</th><th style="width: 5%;"></th></tr>
                    </thead>
                    <tbody>
                        <tr class="item-row">
                            <td><input type="text" name="items[0][description]" class="form-control form-control-sm" placeholder="Description" required></td>
                            <td><input type="number" name="items[0][quantity]" class="form-control form-control-sm qty" value="1" min="1" required></td>
                            <td><input type="number" step="0.01" name="items[0][unit_price]" class="form-control form-control-sm unit-price" value="0.00" min="0" required></td>
                            <td><input type="text" class="form-control form-control-sm line-total" readonly></td>
                            <td><button type="button" class="btn btn-soft-danger btn-sm remove-item"><i class="fas fa-times"></i></button></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"><button type="button" class="btn btn-soft-primary btn-sm" id="addItem"><i class="fas fa-plus me-1"></i> Add Item</button></td>
                            <td class="text-end fw-semibold">Total:</td>
                            <td><input type="text" id="total" class="form-control form-control-sm fw-bold" readonly></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-medium">Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Invoice notes"></textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">Create Invoice</button>
                <a href="{{ route('admin.billing.index') }}" class="btn btn-outline-custom">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
    let itemIndex = 1;
    function calcLineTotal(row) {
        const qty = parseFloat(row.find('.qty').val()) || 0;
        const price = parseFloat(row.find('.unit-price').val()) || 0;
        row.find('.line-total').val((qty * price).toFixed(2));
        calcTotal();
    }
    function calcTotal() {
        let total = 0;
        $('.line-total').each(function() { total += parseFloat($(this).val()) || 0; });
        $('#total').val(total.toFixed(2));
    }
    $(document).ready(function() {
        calcLineTotal($('.item-row'));
        $(document).on('input', '.qty, .unit-price', function() { calcLineTotal($(this).closest('tr')); });
        $('#addItem').click(function() {
            const row = `<tr class="item-row">
                <td><input type="text" name="items[${itemIndex}][description]" class="form-control form-control-sm" placeholder="Description" required></td>
                <td><input type="number" name="items[${itemIndex}][quantity]" class="form-control form-control-sm qty" value="1" min="1" required></td>
                <td><input type="number" step="0.01" name="items[${itemIndex}][unit_price]" class="form-control form-control-sm unit-price" value="0.00" min="0" required></td>
                <td><input type="text" class="form-control form-control-sm line-total" readonly></td>
                <td><button type="button" class="btn btn-soft-danger btn-sm remove-item"><i class="fas fa-times"></i></button></td>
            </tr>`;
            $('#itemsTable tbody').append(row);
            itemIndex++;
        });
        $(document).on('click', '.remove-item', function() {
            if ($('.item-row').length > 1) { $(this).closest('tr').remove(); calcTotal(); }
        });
    });
</script>
@endpush
