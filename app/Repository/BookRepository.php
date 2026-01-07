<?php

namespace App\Repository;

use App\Http\Requests\BookStoreRequest;
use App\Http\Requests\BookUpdateRequest;
use App\Models\Book;

class BookRepository
{
    public function store(BookStoreRequest $bookRequest): Book
    {
        $validated = $bookRequest->validated();
        $book = new Book();
        $book->name = $validated['name'];
        $book->description = $validated['description'];
        $book->created_date = $validated['created_date'];
        $book->author_id = $validated['author_id'];
        $book->company_id = $validated['company_id'];
        $book->save();

        return $book;
    }

    public function update(Book $book, BookUpdateRequest $bookUpdateRequest): Book
    {
        $book->update(
            $bookUpdateRequest->validated()
        );

        return $book->refresh();
    }

    public function delete(Book $book): bool
    {
        return $book->delete();
    }
}
