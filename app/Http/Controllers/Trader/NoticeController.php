<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    /**
     * Display a listing of notices for the authenticated trader
     */
    public function index()
    {
        $trader = Auth::guard('trader')->user();

        // Get general notices and trader-specific notices
        $notices = Notice::where(function ($query) use ($trader) {
            $query->where('type', 'general')
                ->orWhere(function ($q) use ($trader) {
                    $q->where('type', 'individual')
                        ->where('trader_id', $trader->id);
                });
        })
            ->active()
            ->published()
            ->latest('published_at')
            ->paginate(20);

        return view('trader.notices.index', compact('notices'));
    }

    /**
     * Display the specified notice
     */
    public function show(Notice $notice)
    {
        $trader = Auth::guard('trader')->user();

        // Check if trader can view this notice
        if ($notice->type === 'individual' && $notice->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this notice.');
        }

        // Mark as read
        $notice->markAsReadBy($trader->id);

        return view('trader.notices.show', compact('notice'));
    }

    /**
     * Mark notice as read
     */
    public function markAsRead(Notice $notice)
    {
        $trader = Auth::guard('trader')->user();

        // Check if trader can view this notice
        if ($notice->type === 'individual' && $notice->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this notice.');
        }

        $notice->markAsReadBy($trader->id);

        return response()->json(['success' => true]);
    }

    /**
     * Get unread notices count for widget
     */
    public function unreadCount()
    {
        $trader = Auth::guard('trader')->user();

        $count = Notice::where(function ($query) use ($trader) {
            $query->where('type', 'general')
                ->orWhere(function ($q) use ($trader) {
                    $q->where('type', 'individual')
                        ->where('trader_id', $trader->id);
                });
        })
            ->active()
            ->published()
            ->whereDoesntHave('reads', function ($query) use ($trader) {
                $query->where('trader_id', $trader->id);
            })
            ->count();

        return response()->json(['count' => $count]);
    }
}
