@extends('layouts.master')

@section('title', __('main.product'))

@section('content')
    <div class="product-card">
        <div class="row product-card-row">
            <div class="col-md-5 product-card-col">
                <div class="product-image-box">
                    <img src="{{ Storage::url($skus->product->image) }}" alt="{{ $skus->product->__('name') }}">
                </div>
            </div>

            <div class="col-md-7 product-card-col product-info-col">
                <div>
                    <div class="product-category-wrap">
                        <span class="product-category-badge">
                            {{ $skus->product->category->__('name') ?? $skus->product->category->name }}
                        </span>
                    </div>

                    <h1 class="product-title">
                        {{ $skus->product->__('name') }}
                    </h1>

                    <div class="product-price">
                        {{ number_format($skus->price, 0, '.', ' ') }} {{ $currencySymbol }}
                    </div>

                    @isset($skus->product->properties)
                        @if($skus->propertyOptions->count() > 0)
                            <div class="product-properties">
                                @foreach ($skus->propertyOptions as $propertyOption)
                                    <div class="product-property-row">
                                        <span>{{ $propertyOption->property->__('name') }}</span>
                                        <strong>{{ $propertyOption->__('name') }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endisset

                    @if($skus->product->__('description'))
                        <p class="product-description">
                            {{ $skus->product->__('description') }}
                        </p>
                    @endif
                </div>

                <div>
                    @if($skus->isAvailable())
                        <form action="{{ route('basket-add', $skus) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg btn-block product-add-btn">
                                @lang('product.add_to_cart')
                            </button>
                        </form>
                    @else
                        <div class="product-subscribe-box">
                            <p class="product-not-available">
                                @lang('product.not_available')
                            </p>
                            <p class="product-tell-me">
                                @lang('product.tell_me'):
                            </p>

                            @error('email')
                            <div class="alert alert-danger" style="padding: 8px 12px; margin-bottom: 12px;">
                                {{ $message }}
                            </div>
                            @enderror

                            <form method="POST" action="{{ route('subscription', $skus) }}" class="form-inline product-subscribe-form">
                                @csrf
                                <input type="text" name="email" class="form-control" placeholder="Email">
                                <button type="submit" class="btn btn-warning">@lang('product.subscribe')</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
