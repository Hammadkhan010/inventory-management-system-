@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Update Shop Details: {{ $shop->name }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('shops.update', $shop->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Shop Name" value="{{ old('name', $shop->name) }}" required>
                                <label for="name">Shop Name</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" placeholder="Mobile" value="{{ old('mobile', $shop->mobile) }}">
                                <label for="mobile">Mobile Number</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="number" step="0.01" name="balance" id="balance" class="form-control @error('balance') is-invalid @enderror" placeholder="Balance" value="{{ old('balance', $shop->balance) }}">
                                <label for="balance">Current Balance ($)</label>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" placeholder="Address" style="height: 100px;">{{ old('address', $shop->address) }}</textarea>
                                <label for="address">Shop Address</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('shops.index') }}" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">
                            <i class="bi bi-save me-1"></i> Update Shop
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
