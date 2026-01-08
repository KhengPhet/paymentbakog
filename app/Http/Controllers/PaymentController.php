<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use KHQR\BakongKHQR;
use KHQR\Models\IndividualInfo;
use KHQR\Helpers\KHQRData;

class PaymentController extends Controller
{
    public function checkout($id)
    {
        $product = Product::findOrFail($id);

        $merchant = new IndividualInfo( 
            bakongAccountID: 'phet_kheng@bkrt', 
            merchantName: 'kheng phet', 
            merchantCity: 'Phnom Penh', 
            currency: KHQRData::CURRENCY_KHR, 
            amount: $product->price 
        ); 
            $qrResponse = BakongKHQR::generateIndividual($merchant);

        return view('products.checkout', [
            'product' => $product,
            'qr' => $qrResponse->data['qr'] ?? null,
            'md5' => $qrResponse->data['md5'] ?? null,
        ]);
    }

    public function verifyTransaction(Request $request)
    {
        $request->validate([
            'md5' => 'required|string'
        ]);

        try {
            $bakong = new BakongKHQR(env('BAKONG_TOKEN'));
            $result = $bakong->checkTransactionByMD5($request->input('md5'));

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
