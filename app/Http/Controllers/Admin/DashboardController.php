<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\AlbumMedia;
use App\Models\Book;
use App\Models\BookOrder;
use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\PageVisit;
use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $counts = [
            'inquiries' => Inquiry::count(),
            'new_inquiries' => Inquiry::where('status', 'new')->count(),
            'services' => Service::count(),
            'projects' => Project::count(),
            'books' => Book::count(),
            'albums' => Album::count(),
            'gallery_media' => AlbumMedia::count(),
            'pending_orders' => BookOrder::pending()->count(),
            'faqs' => Faq::count(),
        ];

        $recent = Inquiry::latest()->take(6)->get();

        $now = now()->timezone(config('site.visitor_timezone'));

        $visitors = [
            'total' => PageVisit::query()
                ->distinct()
                ->count('visitor_hash'),
            'today' => PageVisit::query()
                ->whereDate('visited_on', $now->toDateString())
                ->count(),
            'month' => PageVisit::query()
                ->whereBetween('visited_on', [
                    $now->copy()->startOfMonth(),
                    $now->copy()->endOfMonth(),
                ])
                ->count(),
            'year' => PageVisit::query()
                ->whereBetween('visited_on', [
                    $now->copy()->startOfYear(),
                    $now->copy()->endOfYear(),
                ])
                ->count(),
        ];

        $visitorDates = [
            'today' => $now->format('F j, Y'),
            'month' => $now->format('F Y'),
            'year' => $now->format('Y'),
        ];

        return view('admin.dashboard', compact('counts', 'recent', 'visitors', 'visitorDates'));
    }
}
