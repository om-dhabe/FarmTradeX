<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\ProvisionalPO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProvisionalPOController extends Controller
{
    /**
     * Display a listing of buyer's provisional POs
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = ProvisionalPO::with(['buyer', 'items.trader', 'order'])
            ->where('buyer_id', $trader->id)
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', (int)$request->status);
        }

        // Filter by converted status
        if ($request->has('converted')) {
            if ($request->converted === 'yes') {
                $query->converted();
            } elseif ($request->converted === 'no') {
                $query->whereNull('order_id');
            }
        }

        // Search by PO number
        if ($request->has('search') && $request->search) {
            $query->where('po_number', 'like', '%' . $request->search . '%');
        }

        $provisionalPOs = $query->paginate(20);

        // Get stats
        $stats = [
            'total_pos' => ProvisionalPO::where('buyer_id', $trader->id)->count(),
            'pending_pos' => ProvisionalPO::where('buyer_id', $trader->id)->pending()->count(),
            'paid_pos' => ProvisionalPO::where('buyer_id', $trader->id)->paid()->count(),
            'converted_pos' => ProvisionalPO::where('buyer_id', $trader->id)->converted()->count(),
        ];

        return view('trader.provisional-pos.index', compact('provisionalPOs', 'stats'));
    }

    /**
     * Display the specified provisional PO
     */
    public function show(ProvisionalPO $provisionalPO)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure the provisional PO belongs to the authenticated trader
        if ($provisionalPO->buyer_id != $trader->id) {
            abort(403, 'Unauthorized access to this provisional PO.');
        }

        $provisionalPO->load([
            'items.trader',
            'items.product',
            'items.inventory',
            'order'
        ]);

        // Check if expired
        $provisionalPO->checkAndMarkExpired();

        $itemsByTrader = $provisionalPO->itemsByTrader();

        return view('trader.provisional-pos.show', compact('provisionalPO', 'itemsByTrader'));
    }
}
