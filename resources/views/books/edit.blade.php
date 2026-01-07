<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование книги</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f7f9;
            padding: 20px;
        }

        .form-wrapper {
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        h2 {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px 14px;
            font-size: 14px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 2px rgba(44, 62, 80, 0.15);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: flex;
            gap: 16px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-save {
            background: #16a34a;
            color: #ffffff;
        }

        .btn-save:hover {
            background: #15803d;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #111827;
        }

        .btn-cancel:hover {
            background: #d1d5db;
        }

        .alert {
            max-width: 700px;
            margin: 0 auto 20px;
            padding: 12px 16px;
            border-radius: 6px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul style="margin:0;padding-left:18px">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-wrapper">
    <h2>Редактирование книги</h2>

    <form method="POST" action="{{ route('books.update', $book->id) }}">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label for="name">Название книги</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $book->name) }}"
            >
        </div>

        <div class="form-group">
            <label for="description">Описание</label>
            <textarea
                name="description"
                id="description"
                rows="4"
            >{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="created_date">Дата создания</label>
                <input
                    type="date"
                    name="created_date"
                    id="created_date"
                    value="{{ old('created_date', $book->created_date?->format('Y-m-d')) }}"
                >
            </div>

            <div class="form-group">
                <label for="author_id">Автор</label>
                <select name="author_id" id="author_id">
                    <option value="">Выберите автора</option>
                    @foreach($authors as $author)
                        <option
                            value="{{ $author->id }}"
                            @selected(old('author_id', $book->author_id) == $author->id)
                        >
                            {{ $author->last_name }} {{ $author->first_name }} {{ $author->father_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="company_id">Компания</label>
            <select name="company_id" id="company_id">
                <option value="">Выберите компанию</option>
                @foreach($companies as $company)
                    <option
                        value="{{ $company->id }}"
                        @selected(old('company_id', $book->company_id) == $company->id)
                    >
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-save">Сохранить</button>
            <a href="{{ route('books.index') }}" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</div>

</body>
</html>
