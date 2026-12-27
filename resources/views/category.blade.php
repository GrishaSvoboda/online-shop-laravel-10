@extends('layouts.master')

@section('title', __('main.category') . $category->__('name'))

@section('content')
    <div style="background-color: #ffffff; padding: 28px 24px; border-radius: 0; border: 1px solid #000000; box-shadow: none; margin-bottom: 30px;">
        <h1 style="margin-top: 0; margin-bottom: 12px; font-size: 32px; font-weight: 800; letter-spacing: -0.02em; color: #000000;">
            {{ $category->__('name') }}
        </h1>
        @if($category->__('description'))
            <p style="color: #262626; font-size: 17px; font-weight: 700; line-height: 1.5; max-width: 720px; margin: 0 auto;">
                {{ $category->__('description') }}
            </p>
        @endif
    </div>

    <div class="row">
        @foreach($category->products->map->skus->flatten() as $sku)
            @include('layouts.card', compact('sku'))
        @endforeach
    </div>
@endsection
