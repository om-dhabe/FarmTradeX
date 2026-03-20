<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display all notices for buyer.
     */
    public function index()
    {
        $notices = Notice::active()
            ->published()
            ->where(function ($q) {
                $q->where('buyer_id', auth()->id()) // Individual notices
                    ->orWhere(function ($sq) {
                        $sq->whereNull('buyer_id')
                            ->whereNull('trader_id'); // General notices
                    });
            })
            ->orderBy('priority', 'desc')
            ->orderBy('published_at', 'desc')
            ->paginate(20);

        return view('buyer.notices.index', compact('notices'));
    }

    /**
     * Mark notice as read.
     */
    public function markRead($id)
    {
        $notice = Notice::findOrFail($id);
        $notice->markAsReadByBuyer(auth()->id());

        return response()->json(['success' => true]);
    }

    /**
     * Get unread count for widget.
     */
    public function unreadCount()
    {
        $count = Notice::active()
            ->published()
            ->where(function ($q) {
                $q->where('buyer_id', auth()->id())
                    ->orWhere(function ($sq) {
                        $sq->whereNull('buyer_id')
                            ->whereNull('trader_id');
                    });
            })
            ->whereDoesntHave('reads', function ($q) {
                $q->where('buyer_id', auth()->id());
            })
            ->count();

        return response()->json(['count' => $count]);
    }
}
