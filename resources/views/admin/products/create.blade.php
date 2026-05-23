@extends('admin.layouts.app')

@section('content')
<h1>{{ isset($product) ? 'Редактировать' : 'Добавить' }} товар</h1>

<form action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}" 
      method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="mb-3">
        <label>Название</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label>Категория</label>
        <select name="category_id" class="form-control" required>
            <option value="">Выберите</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ isset($product) && $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Цена (₸)</label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label>Старая цена (опционально)</label>
        <input type="number" name="old_price" class="form-control" value="{{ old('old_price', $product->old_price ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Описание</label>
        <textarea name="description" class="form-control" rows="5">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Изображение</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if(isset($product) && $product->image)
            <img src="{{ $product->image }}" width="100" class="mt-2">
        @endif
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ isset($product) && $product->is_active ? 'checked' : '' }}>
                <label class="form-check-label">Активен</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_hit" value="1" class="form-check-input" {{ isset($product) && $product->is_hit ? 'checked' : '' }}>
                <label class="form-check-label">Хит продаж</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_new" value="1" class="form-check-input" {{ isset($product) && $product->is_new ? 'checked' : '' }}>
                <label class="form-check-label">Новинка</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check">
                <input type="checkbox" name="is_sale" value="1" class="form-check-input" {{ isset($product) && $product->is_sale ? 'checked' : '' }}>
                <label class="form-check-label">Распродажа</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Сохранить</button>
</form>
@endsection