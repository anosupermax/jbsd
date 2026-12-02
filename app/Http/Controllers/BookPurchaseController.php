<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookPurchaseController extends Controller
{
    public function create(Book $book): View
    {
        $this->ensurePurchasable($book);

        return view('pages.books.purchase', compact('book'));
    }

    public function store(Request $request, Book $book): RedirectResponse
    {
        $this->ensurePurchasable($book);

        if ($request->filled('website')) {
            return redirect()->route('books.show', $book);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        $order = BookOrder::create([
            'book_id' => $book->id,
            'reference' => BookOrder::generateReference(),
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'],
            'status' => BookOrder::STATUS_PENDING,
            'amount' => $book->price,
        ]);

        return redirect()->route('books.purchase.status', [$book, $order->reference]);
    }

    public function uploadProof(Request $request, Book $book, string $reference): RedirectResponse
    {
        $order = BookOrder::query()
            ->where('book_id', $book->id)
            ->where('reference', $reference)
            ->firstOrFail();

        abort_unless($order->isPending(), 403);

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $request->file('payment_proof');
        $extension = strtolower($file->getClientOriginalExtension()) ?: $file->extension();
        $path = $file->storeAs('payments', 'payment-'.$order->reference.'.'.$extension, 'local');

        if ($order->payment_proof && $order->payment_proof !== $path) {
            Storage::disk('local')->delete($order->payment_proof);
        }

        $order->forceFill(['payment_proof' => $path])->save();

        return redirect()->route('books.purchase.submitted', [$book, $order->reference]);
    }

    public function status(Book $book, string $reference): View
    {
        $order = BookOrder::query()
            ->where('book_id', $book->id)
            ->where('reference', $reference)
            ->firstOrFail();

        return view('pages.books.purchase-status', compact('book', 'order'));
    }

    public function submitted(Book $book, string $reference): View
    {
        $order = BookOrder::query()
            ->where('book_id', $book->id)
            ->where('reference', $reference)
            ->firstOrFail();

        return view('pages.books.purchase-submitted', compact('book', 'order'));
    }

    private function ensurePurchasable(Book $book): void
    {
        abort_unless($book->is_published && $book->pdf, 404);
    }
}
