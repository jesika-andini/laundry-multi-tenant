<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Tenant;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|integer|exists:tenants,id',
            'customer_id' => 'required|integer|exists:users,id',
            'service_id' => 'required|integer|exists:services,id',
            'weight' => 'required|numeric|gt:0',
            'payment_method' => 'nullable|string|in:qris,cod',
        ]);

        $tenant = Tenant::where('id', $validated['tenant_id'])
            ->where('status', 'Aktif')
            ->first();

        if (! $tenant) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tenant tidak ditemukan atau tidak aktif',
            ], 404);
        }

        $customer = User::where('id', $validated['customer_id'])
            ->where('role', 'customer')
            ->first();

        if (! $customer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pelanggan tidak valid',
            ], 422);
        }

        $service = Service::query()
            ->withoutGlobalScope('tenant')
            ->where('id', $validated['service_id'])
            ->where('tenant_id', $tenant->id)
            ->where('status', 'Aktif')
            ->first();

        if (! $service) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan atau bukan milik tenant tersebut',
            ], 422);
        }

        $total = round(
            (float) $service->price * (float) $validated['weight'],
            2
        );

        $status = 'Menunggu Pembayaran';
        $paymentMethod = strtolower($validated['payment_method'] ?? 'qris');
        $payment = null;

        $order = DB::transaction(function () use (
            $validated,
            $tenant,
            $customer,
            $service,
            $total,
            $status,
            $paymentMethod,
            &$payment
        ) {
            $order = Order::create([
                'tenant_id' => $tenant->id,
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'order_code' => 'ORD-'.now()->format('ymdHis').Str::upper(Str::random(6)),
                'weight' => $validated['weight'],
                'total_price' => $total,
                'payment_method' => strtoupper($paymentMethod),
                'payment_status' => 'Menunggu Pembayaran',
                'status' => $status,
                'pickup_type' => 'dropoff',
                'address' => null,
                'pickup_at' => null,
                'courier' => null,
                'delivery_fee' => 0,
                'discount' => 0,
                'platform_fee' => Order::PLATFORM_FEE,
                'voucher_code' => null,
            ]);

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => strtoupper($paymentMethod),
                'amount' => $total,
                'status' => 'Menunggu Pembayaran',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $status,
                'note' => 'Pesanan dibuat',
                'changed_by' => $customer->id,
            ]);

            return $order;
        });

        $paymentUrl = null;
        $snapToken = null;

        if ($paymentMethod === 'qris' && $payment) {
            try {
                $snap = app(MidtransService::class)->createSnapTransaction($order, $payment);
                $paymentUrl = $snap['redirect_url'] ?? null;
                $snapToken = $snap['token'] ?? null;
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pesanan berhasil dibuat',
            'data' => $order,
            'payment_url' => $paymentUrl,
            'snap_token' => $snapToken,
        ], 201);
    }

    public function show(Tenant $tenant, Order $order)
    {
        if ($tenant->status !== 'Aktif') {
            return response()->json([
                'status' => 'error',
                'message' => 'Tenant tidak aktif',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $order,
        ], 200);
    }

    public function showLegacy($id)
    {
        return response()->json([
            'status' => 'error',
            'message' => 'Gunakan endpoint pesanan berdasarkan tenant',
        ], 404);
    }
}
