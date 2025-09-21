<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BkashPayment;

class BkashPaymentController extends Controller
{

    public function store(Request $request)
{
    $request->validate([
        'bkash_number' => 'required|digits:11',
        'trx_id' => 'required|unique:bkash_payments,trx_id',
        'amount' => 'required|numeric|min:1',
    ]);


    BkashPayment::create([
        'bkash_number' => $request->bkash_number,
        'trx_id' => $request->trx_id,
        'amount' => $request->amount,
    ]);

    return redirect()->back()->with('success', '✅ Payment recorded successfully!');

}
    function show()
    {
        return view('payment');
    }
    public function index()
{
    $payments = BkashPayment::latest()->get();
    return view('admin.payments.index', compact('payments'));
}
}
