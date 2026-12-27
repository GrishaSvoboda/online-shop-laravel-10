@extends('layouts.master')

@section('title', __('main.title'))

@section('content')
    <form method="GET" action="{{ route('index') }}">
        <div class="filters">
            <div class="filter-prices">
                <label for="price_from">
                    <span>@lang('main.price_from')</span>
                    <input type="text" name="price_from" id="price_from" class="form-control" value="{{ request()->price_from }}">
                </label>
                <label for="price_to">
                    <span>@lang('main.to')</span>
                    <input type="text" name="price_to" id="price_to" class="form-control" value="{{ request()->price_to }}">
                </label>
            </div>

            <div class="filter-checkboxes">
                <label for="hit">
                    <input type="checkbox" name="hit" id="hit" @if(request()->has('hit')) checked @endif>
                    <span>@lang('main.properties.hit')</span>
                </label>
                <label for="new">
                    <input type="checkbox" name="new" id="new" @if(request()->has('new')) checked @endif>
                    <span>@lang('main.properties.new')</span>
                </label>
                <label for="recommend">
                    <input type="checkbox" name="recommend" id="recommend" @if(request()->has('recommend')) checked @endif>
                    <span>@lang('main.properties.recommend')</span>
                </label>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn btn-primary">@lang('main.filter')</button>
                <a href="{{ route('index') }}" class="btn btn-warning">@lang('main.reset')</a>
            </div>
        </div>
    </form>

    <div class="row">
        @foreach($skus as $sku)
            @include('layouts.card', compact('sku'))
        @endforeach
    </div>

    {{ $skus->links() }}
@endsection
