<?php

namespace App\Http\Controllers;

use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Product;
use App\Services\MpesaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function store(Request $request, MpesaService $mpesa): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'delivery_zone_id' => ['required', 'integer', 'exists:delivery_zones,id'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'mpesa_phone' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Product::query()->findOrFail($data['product_id']);

        abort_unless($product->in_stock, 422, 'This product is currently sold out.');

        $sizes = $product->sizes ?? [];
        if ($sizes !== []) {
            validator($data, [
                'size' => ['required', Rule::in($sizes)],
            ])->validate();
        } else {
            $data['size'] = null;
        }

        $colors = $product->colors ?? [];
        if ($colors !== []) {
            validator($data, [
                'color' => ['required', Rule::in($colors)],
            ])->validate();
        } else {
            $data['color'] = null;
        }

        $zone = DeliveryZone::query()
            ->where('is_active', true)
            ->findOrFail($data['delivery_zone_id']);

        $quantity = (int) $data['quantity'];
        $subtotal = round((float) $product->price * $quantity, 2);
        $deliveryFee = round((float) $zone->fee, 2);
        $total = round($subtotal + $deliveryFee, 2);

        $order = Order::query()->create([
            'order_number' => Order::generateNumber(),
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_price' => $product->price,
            'size' => $data['size'],
            'color' => $data['color'],
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'delivery_zone_id' => $zone->id,
            'delivery_zone_name' => $zone->name,
            'delivery_address' => $data['delivery_address'],
            'delivery_fee' => $deliveryFee,
            'total' => $total,
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_email' => $data['customer_email'] ?? null,
            'mpesa_phone' => $data['mpesa_phone'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending_payment',
        ]);

        try {
            $result = $mpesa->stkPush($order);
        } catch (\Throwable $e) {
            Log::warning('M-Pesa STK push failed', [
                'order' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            $order->update([
                'status' => 'failed',
                'mpesa_result_desc' => 'Could not connect to M-Pesa. Please try again.',
            ]);

            return back()->withErrors([
                'mpesa_phone' => 'Could not connect to M-Pesa right now. Please confirm the number and try again.',
            ])->withInput();
        }

        if ($result['ok']) {
            $order->update([
                'mpesa_checkout_request_id' => $result['checkout_request_id'] ?? null,
                'mpesa_merchant_request_id' => $result['merchant_request_id'] ?? null,
                'mpesa_result_desc' => $result['message'],
            ]);

            return to_route('orders.show', $order->order_number)
                ->with('success', $result['message']);
        }

        $order->update([
            'mpesa_result_desc' => $result['message'],
            'status' => $mpesa->isConfigured() ? 'failed' : 'pending_payment',
        ]);

        if (! $mpesa->isConfigured()) {
            return to_route('orders.show', $order->order_number)
                ->with('success', 'Order placed. M-Pesa is being connected — the team will confirm your payment shortly.');
        }

        return back()->withErrors([
            'mpesa_phone' => $result['message'],
        ])->withInput();
    }

    public function show(Order $order): Response
    {
        $order->load('product');

        return Inertia::render('public/OrderShow', [
            'order' => $order,
            'mpesaConfigured' => app(MpesaService::class)->isConfigured(),
        ]);
    }

    public function status(Order $order, MpesaService $mpesa): JsonResponse
    {
        if (! $order->isPaid() && $order->mpesa_checkout_request_id) {
            try {
                $result = $mpesa->query($order);

                if ($result['paid'] && ! $order->isPaid()) {
                    $order->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'mpesa_result_desc' => $result['message'],
                        'mpesa_receipt' => $result['receipt'] ?? $order->mpesa_receipt,
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('M-Pesa status query failed', [
                    'order' => $order->order_number,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $order->refresh();

        return response()->json([
            'status' => $order->status,
            'paid' => $order->isPaid(),
            'receipt' => $order->mpesa_receipt,
            'message' => $order->mpesa_result_desc,
        ]);
    }

    public function callback(Request $request): JsonResponse
    {
        Log::info('M-Pesa callback received', $request->all());

        /** @var array<string, mixed> $callback */
        $callback = $request->input('Body.stkCallback', []);
        $checkoutRequestId = (string) ($callback['CheckoutRequestID'] ?? '');

        if ($checkoutRequestId === '') {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $order = Order::query()
            ->where('mpesa_checkout_request_id', $checkoutRequestId)
            ->first();

        if (! $order) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $resultCode = (string) ($callback['ResultCode'] ?? '');
        $resultDesc = (string) ($callback['ResultDesc'] ?? '');

        if ($resultCode === '0') {
            $receipt = null;
            $items = $callback['CallbackMetadata']['Item'] ?? [];

            foreach ($items as $item) {
                if (($item['Name'] ?? null) === 'MpesaReceiptNumber') {
                    $receipt = is_string($item['Value'] ?? null) ? $item['Value'] : null;
                }
            }

            $order->update([
                'status' => 'paid',
                'paid_at' => now(),
                'mpesa_receipt' => $receipt,
                'mpesa_result_code' => $resultCode,
                'mpesa_result_desc' => $resultDesc,
            ]);
        } else {
            $order->update([
                'status' => in_array($order->status, ['paid', 'processing', 'shipped', 'delivered'], true)
                    ? $order->status
                    : 'failed',
                'mpesa_result_code' => $resultCode,
                'mpesa_result_desc' => $resultDesc,
            ]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
