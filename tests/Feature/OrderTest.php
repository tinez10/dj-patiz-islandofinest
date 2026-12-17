<?php

use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Product;

function makeProduct(): Product
{
    return Product::query()->create([
        'name' => 'Test Tee',
        'slug' => 'test-tee',
        'description' => 'A test tee',
        'price' => 2500,
        'category' => 'Apparel',
        'sizes' => ['M', 'L'],
        'in_stock' => true,
        'is_featured' => false,
        'sort_order' => 1,
    ]);
}

function makeZone(): DeliveryZone
{
    return DeliveryZone::query()->create([
        'name' => 'Within Nairobi',
        'fee' => 0,
        'is_nairobi' => true,
        'is_active' => true,
        'sort_order' => 1,
    ]);
}

test('customer can place a merch order and is redirected to the order page', function () {
    config()->set('services.mpesa.consumer_key', null);

    $product = makeProduct();
    $zone = makeZone();

    $response = $this->post('/orders', [
        'product_id' => $product->id,
        'size' => 'M',
        'quantity' => 2,
        'customer_name' => 'Jane Doe',
        'customer_phone' => '0712345678',
        'customer_email' => 'jane@example.com',
        'delivery_zone_id' => $zone->id,
        'delivery_address' => 'Westlands, Nairobi',
        'mpesa_phone' => '0712345678',
    ]);

    $order = Order::query()->firstOrFail();

    $response->assertRedirect(route('orders.show', $order->order_number));

    expect($order->status)->toBe('pending_payment')
        ->and($order->subtotal)->toBe('5000.00')
        ->and($order->delivery_fee)->toBe('0.00')
        ->and($order->total)->toBe('5000.00')
        ->and($order->product_name)->toBe('Test Tee')
        ->and($order->mpesa_phone)->toBe('0712345678');
});

test('delivery fee is added for zones outside nairobi', function () {
    config()->set('services.mpesa.consumer_key', null);

    $product = makeProduct();
    $zone = DeliveryZone::query()->create([
        'name' => 'Mombasa',
        'fee' => 700,
        'is_nairobi' => false,
        'is_active' => true,
        'sort_order' => 2,
    ]);

    $this->post('/orders', [
        'product_id' => $product->id,
        'size' => 'L',
        'quantity' => 1,
        'customer_name' => 'Jane Doe',
        'customer_phone' => '0712345678',
        'delivery_zone_id' => $zone->id,
        'delivery_address' => 'Nyali, Mombasa',
        'mpesa_phone' => '0712345678',
    ])->assertRedirect();

    $order = Order::query()->firstOrFail();

    expect($order->delivery_fee)->toBe('700.00')
        ->and($order->total)->toBe('3200.00')
        ->and($order->delivery_zone_name)->toBe('Mombasa');
});

test('mpesa callback marks an order as paid', function () {
    $product = makeProduct();
    $zone = makeZone();

    $order = Order::query()->create([
        'order_number' => 'IF-TEST-1',
        'product_id' => $product->id,
        'product_name' => $product->name,
        'product_price' => $product->price,
        'size' => 'M',
        'quantity' => 1,
        'subtotal' => 2500,
        'delivery_zone_id' => $zone->id,
        'delivery_zone_name' => $zone->name,
        'delivery_address' => 'Nairobi',
        'delivery_fee' => 0,
        'total' => 2500,
        'customer_name' => 'Jane',
        'customer_phone' => '0712345678',
        'mpesa_phone' => '254712345678',
        'mpesa_checkout_request_id' => 'ws_CO_123',
        'status' => 'pending_payment',
    ]);

    $this->postJson('/mpesa/callback', [
        'Body' => [
            'stkCallback' => [
                'MerchantRequestID' => '12345',
                'CheckoutRequestID' => 'ws_CO_123',
                'ResultCode' => 0,
                'ResultDesc' => 'The service request is processed successfully.',
                'CallbackMetadata' => [
                    'Item' => [
                        ['Name' => 'Amount', 'Value' => 2500],
                        ['Name' => 'MpesaReceiptNumber', 'Value' => 'QWE123ABC'],
                        ['Name' => 'PhoneNumber', 'Value' => 254712345678],
                    ],
                ],
            ],
        ],
    ])->assertOk();

    $order->refresh();

    expect($order->status)->toBe('paid')
        ->and($order->mpesa_receipt)->toBe('QWE123ABC')
        ->and($order->paid_at)->not->toBeNull();
});
