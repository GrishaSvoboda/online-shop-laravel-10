<p>Уважаемый клиент! Товар {{ $sku->product->__('name') }} появился в наличии.</p>

<a href="{{ route('sku', [$sku->product->category->code, $sku->product->code, $sku]) }}">Перейти к товару</a>
