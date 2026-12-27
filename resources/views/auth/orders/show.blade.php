@extends('auth.layouts.master')

@section('title', 'Заказ №' . $order->id)

@section('content')
    <link href="/css/order.css?v={{ filemtime(public_path('css/order.css')) }}" rel="stylesheet">

    <div class="col-md-12">
        <div class="order-panel">
            <span class="order-badge">Информация о заказе</span>
            <h1>Заказ №{{ $order->id }}</h1>

            <div class="order-meta">
                <p>Заказчик: <b>{{ $order->name }}</b></p>
                <p>Номер телефона: <b>{{ $order->phone }}</b></p>
            </div>

            <div class="table-responsive">
                <table class="table order-table">
                    <thead>
                    <tr>
                        <th>Название</th>
                        <th>Кол-во</th>
                        <th>Цена</th>
                        <th>Стоимость</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($skus as $sku)
                        <tr>
                            <td>
                                <a href="{{ route('sku', [$sku->product->category->code, $sku->product->code, $sku]) }}" class="order-product-link">
                                    <img src="{{ Storage::url($sku->product->image) }}" alt="{{ $sku->product->name }}">
                                    <span>{{ $sku->product->name }}</span>
                                </a>
                            </td>
                            <td>
                                <span class="order-qty-badge">{{ $sku->pivot->count }}</span>
                            </td>
                            <td>{{ number_format($sku->pivot->price, 0, '.', ' ') }} {{ $order->currency->symbol }}</td>
                            <td><b>{{ number_format($sku->pivot->price * $sku->pivot->count, 0, '.', ' ') }} {{ $order->currency->symbol }}</b></td>
                        </tr>
                    @endforeach
                    <tr class="order-total-row">
                        <td colspan="3">Общая стоимость:</td>
                        <td class="order-total-sum">{{ number_format($order->sum, 0, '.', ' ') }} {{ $order->currency->symbol }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
