<?php

namespace App\Http\Controllers;

use App\Services\Supabase;
use App\Support\Rentang;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, Supabase $db)
    {
        $r = Rentang::dari($request);

        return view('dashboard', [
            'rentang' => $r,
            'lap' => $db->rpc('sales_report', ['p_from' => $r->dari->toDateString(), 'p_to' => $r->sampai->toDateString()]),
            'terbaru' => $db->select('transactions', ['select' => 'id,trx_number,cashier_name,status,payment_method,total,created_at', 'order' => 'created_at.desc', 'limit' => 6]),
            'tipis' => collect($db->select('products', ['select' => 'id,name,stock,low_stock', 'track_stock' => 'is.true', 'deleted_at' => 'is.null', 'order' => 'stock.asc']))
                ->filter(fn ($p) => $p['stock'] <= $p['low_stock'])->take(6),
        ]);
    }
}
