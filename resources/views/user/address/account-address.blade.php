@extends('layouts.app')

@section('content')
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <h2 class="page-title">Addresses</h2>
        <div class="row">
            <div class="col-lg-3">
                @include('user.account-nav')
            </div>
            <div class="col-lg-9">
                <div class="page-content my-account__edit">
                    <div class="my-account__edit-form">

                        @if(Session::has('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ Session::get('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form name="account_address_form" action="{{ route('user.account.address.update') }}" method="POST" class="needs-validation" novalidate="">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               placeholder="Full Name" name="name" id="name"
                                               value="{{ old('name', $address->name ?? auth()->user()->name) }}" required="">
                                        <label for="name">Full Name *</label>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                               placeholder="Phone Number" name="phone" id="phone"
                                               value="{{ old('phone', $address->phone ?? auth()->user()->mobile) }}" required="">
                                        <label for="phone">Phone Number *</label>
                                        @error('phone')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('zip') is-invalid @enderror"
                                               placeholder="Zip Code" name="zip" id="zip"
                                               value="{{ old('zip', $address->zip ?? '') }}" required="">
                                        <label for="zip">Zip Code *</label>
                                        @error('zip')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('state') is-invalid @enderror"
                                               placeholder="State" name="state" id="state"
                                               value="{{ old('state', $address->state ?? '') }}" required="">
                                        <label for="state">State *</label>
                                        @error('state')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('city') is-invalid @enderror"
                                               placeholder="Town / City" name="city" id="city"
                                               value="{{ old('city', $address->city ?? '') }}" required="">
                                        <label for="city">Town / City *</label>
                                        @error('city')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('address') is-invalid @enderror"
                                               placeholder="House no, Building Name" name="address" id="address"
                                               value="{{ old('address', $address->address ?? '') }}" required="">
                                        <label for="address">House no, Building Name *</label>
                                        @error('address')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('locality') is-invalid @enderror"
                                               placeholder="Road Name, Area, Colony" name="locality" id="locality"
                                               value="{{ old('locality', $address->locality ?? '') }}">
                                        <label for="locality">Road Name, Area, Colony</label>
                                        @error('locality')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control @error('landmark') is-invalid @enderror"
                                               placeholder="Landmark" name="landmark" id="landmark"
                                               value="{{ old('landmark', $address->landmark ?? '') }}">
                                        <label for="landmark">Landmark</label>
                                        @error('landmark')
                                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="my-3">
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection