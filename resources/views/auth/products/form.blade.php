@extends('auth.layouts.master')

@isset($product)
    @section('title', 'Редактировать товар ' . $product->name)
@else
    @section('title', 'Создать товар')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($product)
            <h1>Редактировать товар <b>{{ $product->name }}</b></h1>
        @else
            <h1>Добавить товар</h1>
        @endisset

        <form method="POST" enctype="multipart/form-data"
              @isset($product)
                  action="{{ route('products.update', $product) }}"
              @else
                  action="{{ route('products.store') }}"
            @endisset
        >
            <div>
                @isset($product)
                    @method('PUT')
                @endisset
                @csrf

                <div class="input-group row">
                    <label for="code" class="col-sm-2 col-form-label">Код: </label>
                    <div class="col-sm-6">
                        @include('auth.layouts.error', ['fieldName' => 'code'])
                        <input type="text" class="form-control" name="code" id="code"
                               value="@isset($product){{ $product->code }}@endisset">
                    </div>
                </div>

                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-6">
                        @include('auth.layouts.error', ['fieldName' => 'name'])
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($product){{ $product->name }}@endisset">
                    </div>
                </div>

                <div class="input-group row">
                    <label for="category_id" class="col-sm-2 col-form-label">Категория: </label>
                    <div class="col-sm-6">
                        @include('auth.layouts.error', ['fieldName' => 'category_id'])
                        <select name="category_id" id="category_id" class="form-control">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                        @isset($product)
                                            @if($product->category_id == $category->id)
                                                selected
                                    @endif
                                    @endisset
                                >{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="input-group row">
                    <label for="description" class="col-sm-2 col-form-label">Описание: </label>
                    <div class="col-sm-6">
                        @include('auth.layouts.error', ['fieldName' => 'description'])
                        <textarea name="description" id="description" class="form-control"
                                  rows="5">@isset($product){{ $product->description }}@endisset</textarea>
                    </div>
                </div>

                <div class="input-group row">
                    <label for="image" class="col-sm-2 col-form-label">Картинка: </label>
                    <div class="col-sm-6">
                        <label class="btn btn-primary btn-file" style="cursor: pointer;">
                            Загрузить <input type="file" style="display: none;" name="image" id="image">
                        </label>
                    </div>
                </div>

                <div class="input-group row">
                    <label class="col-sm-2 col-form-label">Свойства товара: </label>
                    <div class="col-sm-6" style="padding-top: 7px;">
                        @include('auth.layouts.error', ['fieldName' => 'property_id[]'])
                        @foreach($properties as $property)
                            <div style="margin-bottom: 8px; display: flex; align-items: center;">
                                <input type="checkbox" name="property_id[]"
                                       value="{{ $property->id }}" id="prop_{{ $property->id }}"
                                       style="margin: 0 10px 0 0; cursor: pointer;"
                                       @if(isset($product) && $product->properties->contains($property->id))
                                           checked
                                    @endif
                                >
                                <label for="prop_{{ $property->id }}" style="color: #ffffff; margin: 0; cursor: pointer;">
                                    {{ $property->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                @foreach ([
                    'hit' => 'Хит',
                    'new' => 'Новинка',
                    'recommend' => 'Рекомендуемые'
                ] as $field => $title)
                    <div class="input-group row">
                        <label for="{{ $field }}" class="col-sm-2 col-form-label">{{ $title }}: </label>
                        <div class="col-sm-6" style="display: flex; align-items: center;">
                            <input type="checkbox" name="{{ $field }}" id="{{ $field }}"
                                   style="margin: 0;"
                                   @if(isset($product) && $product->$field === 1)
                                       checked
                                @endif
                            >
                        </div>
                    </div>
                @endforeach

                <div class="input-group row">
                    <div class="col-sm-6 offset-sm-2">
                        <button class="btn btn-success">Сохранить</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
