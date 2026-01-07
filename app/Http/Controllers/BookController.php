<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookStoreRequest;
use App\Http\Requests\BookUpdateRequest;
use App\Models\Book;
use App\Repository\BookRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    private BookRepository $bookRepository;
    private const PER_PAGE = 1000;

    public function __construct(
        BookRepository $bookRepository
    )
    {
        $this->bookRepository = $bookRepository;
    }

    public function index(Request $request): View
    {
        $search = $request->input('search');
        $query = Book::query()->select([
            'books.id',
            'books.name',
            'books.description',
            'books.created_date',
            'books.author_id',
            'books.company_id',
        ])->with(['author' => function ($query) {
            $query->select([
                'authors.id',
                'authors.first_name',
                'authors.last_name',
                'authors.father_name',
            ]);
        }, 'company' => function ($query) {
            $query->select([
                'companies.id',
                'companies.name',
                'companies.city_id',
            ]);
        }, 'company.city' => function ($query) {
            $query->select([
                'cities.id',
                'cities.name',
            ]);
        }]);

        if (!empty($search)) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        return view('books.index', [
            'books' => $query->paginate(self::PER_PAGE),
        ]);
    }

    public function create(): View
    {
        $authors = \App\Models\Author::query()->where('active', true)->get(['id', 'first_name', 'last_name', 'father_name']);
        $companies = \App\Models\Company::query()->get(['id', 'name']);

        return view('books.create', [
            'authors' => $authors,
            'companies' => $companies,
        ]);
    }

    public function store(BookStoreRequest $bookRequest): RedirectResponse
    {
        $this->bookRepository->store($bookRequest);
        return redirect()->route('books.index')->with(['success' => 'Книга успешно создана']);
    }

    public function edit(Book $book): View
    {
        $authors = \App\Models\Author::query()->where('active', true)->get(['id', 'first_name', 'last_name', 'father_name']);
        $companies = \App\Models\Company::query()->get(['id', 'name']);

        return view('books.edit', [
            'book' => $book,
            'authors' => $authors,
            'companies' => $companies,
        ]);
    }

    public function update(Book $book, BookUpdateRequest $bookUpdateRequest): RedirectResponse
    {
        $this->bookRepository->update($book, $bookUpdateRequest);

        return redirect()->route('books.index')->with(['success' => 'Книга успешно обновлена']);
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->bookRepository->delete($book);
        return redirect()->route('books.index')->with(['success' => 'Книга успешно удалена']);
    }
}
