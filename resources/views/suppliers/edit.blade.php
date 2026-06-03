@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="fw-bold mb-0">Update Supplier: {{ $supplier->name }}</h5>
            </div>
            <div class="card-body pt-4">
                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Name" value="{{ old('name', $supplier->name) }}" required>
                        <label for="name">Company/Supplier Name</label>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" name="contact_info" id="contact_info" class="form-control @error('contact_info') is-invalid @enderror" placeholder="Contact" value="{{ old('contact_info', $supplier->contact_info) }}">
                        <label for="contact_info">Email or Phone</label>
                        @error('contact_info')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-floating mb-4">
                        <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" placeholder="Address" style="height: 100px">{{ old('address', $supplier->address) }}</textarea>
                        <label for="address">Billing/Shipping Address</label>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('suppliers.index') }}" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Update Supplier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'Edit Supplier';
</script>
@endsection
