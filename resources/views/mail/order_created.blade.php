<p>Уважаемый {{ $name }}!</p>

<p>Ваш заказ на сумму {{ $fullSum }} {{ $currencySymbol }} оформлен.</p>

<table>
    <tbody>
    @foreach($order->skus as $sku)
        <tr>
            <td>
                <a href="{{ route('sku', [$sku->product->category->code, $sku->product->code, $sku]) }}">
                    {{ $sku->product->__('name') }}
                </a>
            </td>
            <td>{{ $sku->countInOrder }} шт.</td>
            <td>{{ $sku->price }} {{ $currencySymbol }}</td>
            <td>{{ $sku->getPriceForCount() }} {{ $currencySymbol }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
