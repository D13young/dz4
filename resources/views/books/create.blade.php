@extends('layouts.app')
@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h2>Добавить книгу</h2>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        {{-- Название --}}
        <div class="mb-3">
            <label for="name" class="form-label">Название книги *</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                required
            >
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Описание --}}
        <div class="mb-3">
            <label for="description" class="form-label">Описание *</label>
            <textarea
                name="description"
                id="description"
                rows="4"
                class="form-control @error('description') is-invalid @enderror"
                required
            >{{ old('description') }}</textarea>
            @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Дата создания --}}
        <div class="mb-3">
            <label for="created_date" class="form-label">Дата создания *</label>
            <input
                type="date"
                name="created_date"
                id="created_date"
                class="form-control @error('created_date') is-invalid @enderror"
                value="{{ old('created_date') }}"
                required
            >
            @error('created_date')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Автор --}}
        <div class="mb-3">
            <label for="author_id" class="form-label">Автор *</label>
            <select
                name="author_id"
                id="author_id"
                class="form-control @error('author_id') is-invalid @enderror"
                required
            >
                <option value="">Выберите автора</option>
                @foreach($authors as $author)
                    <option
                        value="{{ $author->id }}"
                        {{ old('author_id') == $author->id ? 'selected' : '' }}
                    >
                        {{ $author->last_name }} {{ $author->first_name }} {{ $author->father_name }}
                    </option>
                @endforeach
            </select>
            @error('author_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Компания --}}
        <div class="mb-3">
            <label for="company_id" class="form-label">Компания *</label>
            <select
                name="company_id"
                id="company_id"
                class="form-control @error('company_id') is-invalid @enderror"
                required
            >
                <option value="">Выберите компанию</option>
                @foreach($companies as $company)
                    <option
                        value="{{ $company->id }}"
                        {{ old('company_id') == $company->id ? 'selected' : '' }}
                    >
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
            @error('company_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Кнопки --}}
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">
                Создать книгу
            </button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
@endsection
