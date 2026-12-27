@extends('layouts.master')

@section('title', __('basket.place_order'))

@section('content')
    <div style="max-width: 540px; margin: 20px auto; background-color: #ffffff; padding: 30px; border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04); text-align: left;">
        <h1 style="margin-top: 0; margin-bottom: 10px; font-size: 26px; font-weight: 700; color: #0f172a; text-align: center;">
            @lang('basket.approve_order')
        </h1>

        <p style="text-align: center; font-size: 16px; color: #475569; margin-bottom: 20px;">
            @lang('basket.full_cost'): <b style="color: #0f172a; font-size: 18px;">{{ number_format($order->getFullSum(), 0, '.', ' ') }} {{ $currencySymbol }}.</b>
        </p>

        <hr style="margin-top: 0; margin-bottom: 20px;">

        <form action="{{ route('basket-confirm') }}" method="POST">
            @csrf
            <p style="font-weight: 600; color: #334155; margin-bottom: 15px;">@lang('basket.personal_data'):</p>

            <div class="form-group">
                <label for="name" style="color: #334155;">@lang('basket.data.name'):</label>
                @error('name')
                <div class="alert alert-danger" style="padding: 6px 12px; margin-bottom: 8px; font-size: 13px;">{{ $message }}</div>
                @enderror
                <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name ?? '') }}" class="form-control" style="border-radius: 6px;">
            </div>

            <div class="form-group">
                <label for="phone" style="color: #334155;">@lang('basket.data.phone'):</label>
                @error('phone')
                <div class="alert alert-danger" style="padding: 6px 12px; margin-bottom: 8px; font-size: 13px;">{{ $message }}</div>
                @enderror
                <div class="input-group">
                    <span class="input-group-addon" style="background-color: #404040; color: #ffffff; border-color: #404040; font-weight: 600; border-radius: 6px 0 0 6px;">+7</span>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control"
                           maxlength="10" placeholder="9991234567"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           style="border-radius: 0 6px 6px 0;">
                </div>
            </div>

            @guest
                <div class="form-group">
                    <label for="email" style="color: #334155;">@lang('basket.data.email') (необязательно):</label>
                    @error('email')
                    <div class="alert alert-danger" style="padding: 6px 12px; margin-bottom: 8px; font-size: 13px;">{{ $message }}</div>
                    @enderror
                    <input type="text" name="email" id="email" value="{{ old('email') }}" class="form-control" style="border-radius: 6px;">
                </div>
            @endguest

            <button type="submit" class="btn btn-success btn-block" style="margin-top: 25px; padding: 10px; font-size: 16px; font-weight: 600; border-radius: 6px;">
                @lang('basket.approve_order')
            </button>
        </form>
    </div>
@endsection
