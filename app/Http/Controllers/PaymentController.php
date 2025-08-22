<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\Payment;
use Exception;
class PaymentController extends Controller
{
    public function index(){
        $payment = Payment::all();
        return response()->json($payment);
    }
    public function store(Request $request)
    {
        // ✅ Add validation
       try{
         $validated = $request->validate([
            'from_city'   => 'required|string|max:255',
            'to_city'     => 'required|string|max:255',
            'travel_date' => 'required|date',     // enforce proper date
            'seats'       => 'required|array|min:1',
            'passengers'  => 'required|array|min:1',
            'amount'      => 'required|numeric|min:0',
            'status'      => 'required|string|in:pending,success,failed',
        ]);

        $payment = Payment::create( $validated );

        return response()->json([
            'message' => 'Payment stored successfully',
            'payment' => $payment,
        ]);
    }catch(Exception $e){
        return response()->json([
            'message' => 'Server Error',
            'error' => $e->getMessage(),
        ], 500);    

    }
    catch (ValidationException $e) {
    return response()->json([
        'message' => 'Validation Error',
        'errors' => $e->errors(),
    ], 422);
}
    }
}
