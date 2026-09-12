<?php

namespace App\Http\Controllers;

use App\Exceptions\InfinitePayException;
use App\Models\Order;
use App\Services\InfinitePayPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InfinitePayWebhookController extends Controller
{
    public function __invoke(Request $request, InfinitePayPayment $payment): JsonResponse
    {
        $payload = $request->all();
        $orderNsu = $payload['order_nsu'] ?? null;

        if (! is_string($orderNsu) || $orderNsu === '') {
            return response()->json([
                'success' => false,
                'message' => 'Pedido não encontrado',
            ], 400);
        }

        $order = Order::query()->where('number', $orderNsu)->first();

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Pedido não encontrado',
            ], 400);
        }

        try {
            if (! $payment->confirm($order, $payload)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pagamento ainda não confirmado',
                ], 400);
            }
        } catch (InfinitePayException $e) {
            Log::warning('InfinitePay webhook rejected', [
                'order' => $order->number,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => null,
        ]);
    }
}
