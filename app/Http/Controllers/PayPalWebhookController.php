<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class PayPalWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $event = $request->event_type;

        if ($event === 'BILLING.SUBSCRIPTION.ACTIVATED') {
            $userId = $request->resource['custom_id'] ?? null;

            if ($userId) {
                Customer::where('user_id', $userId)
                    ->latest()
                    ->update(['status' => 'active']);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
