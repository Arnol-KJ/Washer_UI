<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function createPayment(Request $request)
    {
        $request->validate([
            'userName' => 'required | string',
            'email' => 'required | email',
            'amount' => 'required | string',
            'detail' => 'required | string',
            'store_id' => 'required | string'
        ]);

        $payload = [
            "accountId" => "TNPTESTA",
            "accountChannel" => "tonowpay",
            "amount" => $request->amount,
            "detail" => $request->detail,
            "customerEmail" => $request->email,
            "customerName" => $request->userName,

            "referenceId1" => $request->detail,
            "referenceId2" => $request->store_id,
            "referenceId3" => "",
            "referenceId4" => "",
            "referenceId5" => "",

            // webhook URL ของ Laravel
            // "backgroundUrl" => route('payment.webhook'),
            //ใช้เว็บฮุคอันนี้ดูผล ค่อยไปทำต่อตอนที่จัดการเซิร์ฟได้
            "backgroundUrl" => "https://webhook.site/004384c1-c9fe-4d00-ac11-287d0101b1b5",
            "redirectUrl" => "",
            "encryptCode" => "",

            "charge" => [
                "merchantEmail" => "",
                "accountChannel" => "tonowMobileBanking"
            ]
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'User-Agent' => 'Chrome 15.0.874'
        ])->post('https://gateway.tonow.net/v3/paymentToken', $payload);


        if (!$response->successful()) {
            abort(500, 'Payment API error');
        }


        $paymentLink = $response->json('data.redirectUri');
        if (!$paymentLink) {
            return response()->json($response->json(), 500);
        }

        return redirect()->away($paymentLink);
    }

    public function payHook(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Not a json type'], 400);
        }
        try {


            $request->validate([
                'payId' => 'required',
                'customerName' => 'required',
                'customerEmail' => 'required',
                // 'customerPhone' => 'required',
                'paymentId' => 'required',
                'confirmId' => 'required',
                'transactionDateandTime' => 'required',
                'transactionAmount' => 'required',
                'transactionFee' => 'sometimes | nullable',
                'transactionTax' => 'sometimes | nullable',
                'transactionStatus' => 'required',
                'bankCode' => 'required',
                "referenceId1" => 'required',
                "referenceId2" => 'required'
            ]);

            $payId = $request->json('payId');
            $customerName = $request->json('customerName');
            $customerEmail = $request->json('customerEmail');
            // $customerPhone = $request->json('customerPhone');
            $paymentId = $request->json('paymentId');
            $confirmId = $request->json('confirmId');
            $tDate = $request->json('transactionDateandTime');
            $tAmount = $request->json('transactionAmount');
            $tFee = $request->json('transactionFee');
            $tTax = $request->json('transactionTax');
            $tStatus = $request->json('transactionStatus');
            $bankcode = $request->json('bankCode');
            $espId = $request->json('referenceId1');
            $storeId = $request->json('referenceId2');

            if ($tStatus == "completed") {
                Receipt::create([
                    'payId' => $payId,
                    'customerName' => $customerName,
                    'customerEmail' => $customerEmail,
                    'customerPhone' => '011',
                    'paymentId' => $paymentId,
                    'confirmId' => $confirmId,
                    'transactionDateandTime' => $tDate,
                    'transactionAmount' => $tAmount,
                    'transactionFee' => $tFee,
                    'transactionTax' => $tTax,
                    'transactionStatus' => $tStatus,
                    'bankCode' => $bankcode,
                    'espid' => $espId,
                    'store_id' => $storeId
                ]);

                Http::post('http://192.168.31.33:8080/api/machineSession', [
                    'status' => 'running',
                    'espid' => $espId,
                    'store_id' => $storeId
                ]);
                return response()->json([
                    'success' => 'hook allow'
                ]);
            } elseif ($tStatus == 'created') {
                return;
            }
        } catch (\Exception $error) {
            return response()->json([
                'error' => 'something wrong',
                'message' => $error->getMessage()
            ], 400);
        }
    }
}
