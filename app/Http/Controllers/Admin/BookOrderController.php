<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookPurchaseApproved;
use App\Models\BookOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class BookOrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $term = trim($request->string('q')->toString());

        $query = BookOrder::query()->with('book')->latest();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if ($term !== '') {
            $query->where(function ($query) use ($term) {
                $query->where('reference', 'like', '%'.$term.'%')
                    ->orWhere('email', 'like', '%'.$term.'%')
                    ->orWhere('name', 'like', '%'.$term.'%')
                    ->orWhereHas('book', fn ($book) => $book->where('title', 'like', '%'.$term.'%'));
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => BookOrder::count(),
            'pending' => BookOrder::pending()->count(),
            'approved' => BookOrder::approved()->count(),
            'rejected' => BookOrder::where('status', BookOrder::STATUS_REJECTED)->count(),
        ];

        return view('admin.book-orders.index', compact('orders', 'counts', 'status', 'term'));
    }

    public function proof(BookOrder $order)
    {
        $path = $order->payment_proof;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download(
            $path,
            'payment-'.$order->reference.'.'.pathinfo($path, PATHINFO_EXTENSION),
        );
    }

    public function approve(BookOrder $order): RedirectResponse
    {
        if ($order->isApproved()) {
            return back()->with('status', 'This order was already approved.');
        }

        $path = $order->book?->pdf;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            return back()->withErrors([
                'order' => 'The book PDF is missing. Upload the PDF on the book before approving this order.',
            ]);
        }

        $order->forceFill([
            'status' => BookOrder::STATUS_APPROVED,
            'approved_at' => now(),
        ])->save();

        try {
            Mail::to($order->email)->send(new BookPurchaseApproved($order));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'order' => 'The order was approved, but the email could not be sent. Check your mail configuration and try again.',
            ]);
        }

        return back()->with('status', 'Order approved — the book has been emailed to '.$order->email.'.');
    }

    public function reject(BookOrder $order): RedirectResponse
    {
        $order->forceFill(['status' => BookOrder::STATUS_REJECTED])->save();

        return back()->with('status', 'Order marked as rejected.');
    }

    public function destroy(BookOrder $order): RedirectResponse
    {
        $order->delete();

        return back()->with('status', 'Order deleted.');
    }
}
