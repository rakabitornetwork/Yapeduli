<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\TeamMember;
use App\Support\VisitorStatistics;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(VisitorStatistics $statistics): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'programs' => Program::query()->count(),
                'published_posts' => Post::query()->where('status', PostStatus::Published)->count(),
                'draft_posts' => Post::query()->where('status', PostStatus::Draft)->count(),
                'gallery' => GalleryItem::query()->count(),
                'team' => TeamMember::query()->count(),
                'partners' => Partner::query()->count(),
                'unread_messages' => ContactMessage::query()->unread()->count(),
            ],
            'visitorSummary' => $statistics->summary(),
            'dailyVisitors' => $statistics->daily(14),
            'latestMessages' => ContactMessage::query()->latest()->limit(5)->get(),
            'latestPosts' => Post::query()->latest()->limit(5)->get(),
        ]);
    }
}
