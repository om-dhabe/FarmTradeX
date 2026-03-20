<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Trader;
use App\Models\TraderDocument;
use App\Models\BankDetail;
use App\Models\StatutoryDetail;

class DashboardController extends Controller
{
    public function index()
    {
        $trader = Auth::guard('trader')->user();

        if (!$trader) {
            return redirect()->route('login')->with('error', 'Please login to access trader panel');
        }

        // Redirect all traders to the unified trader dashboard
        return redirect()->route('trader.dashboard');
    }
}
