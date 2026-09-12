<?php

namespace App\Http\Controllers;

use App\Exceptions\PagBankException;
use App\Models\Order;
use App\Services\PagBankPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PagBankWebhookController extends Controller
{
    public function __invoke(Request $request, PagBankPayment $payment): JsonResponse
    {
        $payload = $request->all();

        if (isset($payload['notificationCode'])) {
            return response()->json(['success' => true]);
        }

        $orderId = is_string($payload['id'] ?? null) ? $payload['id'] : '';
        $reference = is_string($payload['reference_id'] ?? null) ? $payload['reference_id'] : '';

        if ($orderId === '' && $reference === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pedido não encontrado',
            ], 400);
        }

        $order = Order::query()
            ->where(function ($query) use ($orderId, $reference) {
                if ($orderId !== '') {
                    $query->orWhere('pagbank_order_id', $orderId);
                }

                if ($reference !== '') {
                    $query->orWhere('number', $reference);
                }
            })
            ->first();

        if (! $order) {
            Log::info('PagBank webhook for unknown order', [
                'id' => $orderId,
                'reference_id' => $reference,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Pedido não encontrado',
            ], 400);
        }

        try {
            $paid = $order->pagbank_order_id
                ? $payment->sync($order)
                : $payment->confirmFromRemote($order, $payload);
        } catch (PagBankException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'paid' => $paid || $order->fresh()?->isPaid(),
        ]);
    }
}
