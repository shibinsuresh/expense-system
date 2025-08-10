@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Submit New Expense</div>
    <div class="card-body">
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
            </div>
            
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" max="{{ date('Y-m-d') }}" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="receipt" class="form-label">Receipt (JPEG, PNG, PDF - Max 2MB)</label>
                <input type="file" class="form-control" id="receipt" name="receipt" accept=".jpeg,.jpg,.png,.pdf" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Submit Expense</button>
         </form>
    </div>
</div>
@endsection
