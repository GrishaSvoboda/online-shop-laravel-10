@extends('layouts.master')

@section('title', __('basket.cart'))

@section('content')
    <div class="panel panel-default basket-panel">
        <h1 class="basket-title">@lang('basket.cart')</h1>

        @if(isset($order) && $order->skus->count() > 0)
            <p class="basket-subtitle">@lang('basket.ordering')</p>

            <div class="table-responsive">
                <table class="table table-striped basket-table">
                    <thead>
                    <tr>
                        <th>@lang('basket.name')</th>
                        <th>@lang('basket.count')</th>
                        <th>@lang('basket.price')</th>
                        <th>@lang('basket.cost')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($order->skus as $sku)
                        <tr>
                            <td>
                                <a href="{{ route('sku', [$sku->product->category->code, $sku->product->code, $sku]) }}" class="basket-product">
                                    <img src="{{ Storage::url($sku->product->image) }}" alt="{{ $sku->product->__('name') }}">
                                    <span>{{ $sku->product->__('name') }}</span>
                                </a>
                            </td>
                            <td>
                                <span class="badge basket-badge">{{ $sku->countInOrder }}</span>
                                <div class="btn-group form-inline">
                                    <form action="{{ route('basket-remove', $sku) }}" method="POST">
                                        <button type="submit" class="btn btn-sm">
                                            <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                                        </button>
                                        @csrf
                                    </form>
                                    <form action="{{ route('basket-add', $sku) }}" method="POST">
                                        <button type="submit" class="btn btn-sm">
                                            <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                                        </button>
                                        @csrf
                                    </form>
                                </div>
                            </td>
                            <td class="basket-price">{{ number_format($sku->price, 0, '.', ' ') }} {{ $currencySymbol }}</td>
                            <td class="basket-cost">{{ number_format($sku->price * $sku->countInOrder, 0, '.', ' ') }} {{ $currencySymbol }}</td>
                        </tr>
                    @endforeach
                    <tr class="basket-total">
                        <td colspan="3">@lang('basket.full_cost'):</td>
                        <td>{{ number_format($order->getFullSum(), 0, '.', ' ') }} {{ $currencySymbol }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="basket-actions">
                <a role="button" class="btn" href="{{ route('basket-place') }}">@lang('basket.place_order')</a>
            </div>
        @else
            <p class="basket-subtitle" style="margin: 25px 0;">Ваша корзина пока пуста.</p>
            <div class="basket-actions">
                <a role="button" class="btn" href="{{ route('index') }}">Перейти в каталог</a>
            </div>
        @endif
    </div>
@endsection
