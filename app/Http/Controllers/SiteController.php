<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Service;

class SiteController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function services()
    {
        return view('pages.services.index');
    }

    public function service(Service $service)
    {
        abort_unless($service->is_published, 404);

        $related = Service::published()
            ->whereKeyNot($service->getKey())
            ->ordered()
            ->take(3)
            ->get();

        return view('pages.services.show', compact('service', 'related'));
    }

    public function work()
    {
        return view('pages.work');
    }

    public function gallery()
    {
        return view('pages.gallery');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function books()
    {
        $books = Book::published()->ordered()->get();

        return view('pages.books.index', compact('books'));
    }

    public function book(Book $book)
    {
        abort_unless($book->is_published, 404);

        $related = Book::published()
            ->whereKeyNot($book->getKey())
            ->ordered()
            ->take(3)
            ->get();

        return view('pages.books.show', compact('book', 'related'));
    }
}
