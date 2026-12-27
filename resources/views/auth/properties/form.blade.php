@extends('auth.layouts.master')

@isset($property)
    @section('title', 'Редактировать свойство ' . $property->name)
@else
    @section('title', 'Создать свойство')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($property)
            <h1>Редактировать свойство {{ $property->name }}</h1>
        @else
            <h1>Добавить свойство</h1>
        @endisset

        <form method="POST" enctype="multipart/form-data"
              @isset($property)
                  action="{{ route('properties.update', $property) }}"
              @else
                  action="{{ route('properties.store') }}"
            @endisset
        >
            <div>
                @isset($property)
                    @method('PUT')
                @endisset
                @csrf

                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-6">
                        @error('name')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($property){{ $property->name }}@endisset">
                    </div>
                </div>

                <div class="input-group row">
                    <div class="col-sm-6 offset-sm-2">
                        <button class="btn btn-success">Сохранить</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
