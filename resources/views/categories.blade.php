@extends('layouts.master')

@section('title', __('main.all_categories'))

@section('content')
    @foreach($categories as $category)
        <div class="panel panel-default" style="min-height: 220px; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 30px 24px; border: 1px solid #000000; box-shadow: none; background-color: #ffffff;">
            <a href="{{ route('category', $category->code) }}" style="text-decoration: none; color: #000000; display: inline-block;">
                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->__('name') }}" style="max-height: 64px; max-width: 100%; object-fit: contain; margin-bottom: 14px;">
                <h2 style="margin-top: 0; margin-bottom: 10px; font-size: 28px; font-weight: 800; letter-spacing: -0.02em; color: #000000;">{{ $category->__('name') }}</h2>
            </a>
            <p style="color: #262626; font-size: 17px; font-weight: 700; line-height: 1.5; max-width: 720px; margin: 0 auto;">
                {{ $category->__('description') }}
            </p>
        </div>
    @endforeach
@endsection
