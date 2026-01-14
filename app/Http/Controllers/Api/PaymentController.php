<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * POST /api/payments
     * Body: booking_code (required), payment_method (optional), amount (optional)
     * AUTH: user harus login (token)
     * RULE: user hanya boleh bayar booking miliknya
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_code'   => 'required|string',
            'payment_method' => 'nullable|string|max:50',
            'amount'         => 'nullable|numeric|min:0',
        ]);

        // booking harus milik user yang login
        $booking = Booking::where('booking_code', $validated['booking_code'])
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan atau bukan milik kamu.'
            ], 403);
        }

        // kalau booking sudah paid, jangan bikin payment baru (optional tapi rapi)
        if (($booking->status ?? null) === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Booking ini sudah dibayar.'
            ], 400);
        }

        // Amount default dari booking kalau ada
        $amount = $validated['amount']
            ?? ($booking->total_price ?? $booking->total ?? $booking->price ?? 0);

        $payment = Payment::create([
            'booking_id'     => $booking->id,
            'payment_code'   => $this->generatePaymentCode(),
            'payment_method' => $validated['payment_method'] ?? 'manual',
            'amount'         => $amount,
            'status'         => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment berhasil dibuat.',
            'data'    => $payment->load('booking'),
        ], 201);
    }

    /**
     * POST /api/payments/{paymentCode}/confirm
     * AUTH required
     * RULE: user hanya bisa confirm payment miliknya (booking miliknya)
     */
    public function confirm(Request $request, $paymentCode)
    {
        $payment = Payment::where('payment_code', $paymentCode)->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment tidak ditemukan.'
            ], 404);
        }

        // pastikan payment ini milik user login
        $booking = Booking::where('id', $payment->booking_id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.'
            ], 403);
        }

        // kalau sudah paid, jangan update ulang (biar rapi)
        if ($payment->status === 'paid') {
            return response()->json([
                'success' => true,
                'message' => 'Payment sudah dikonfirmasi sebelumnya.',
                'data'    => $payment->load('booking'),
            ]);
        }

        $payment->status = 'paid';
        $payment->save();

        // update booking status jadi paid
        $booking->status = 'paid';
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Payment dikonfirmasi (paid).',
            'data'    => $payment->load('booking'),
        ]);
    }

    /**
     * POST /api/payments/{paymentCode}/fail
     * OPTIONAL: simulasi gagal bayar
     */
    public function fail(Request $request, $paymentCode)
    {
        $payment = Payment::where('payment_code', $paymentCode)->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment tidak ditemukan.'
            ], 404);
        }

        // pastikan payment ini milik user login
        $booking = Booking::where('id', $payment->booking_id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.'
            ], 403);
        }

        $payment->status = 'failed';
        $payment->save();

        return response()->json([
            'success' => true,
            'message' => 'Payment di-set failed.',
            'data'    => $payment->load('booking'),
        ]);
    }

    /**
     * GET /api/payments/booking/{bookingCode}
     * AUTH required
     * RULE: user hanya boleh lihat payment booking miliknya
     */
    public function byBooking(Request $request, $bookingCode)
    {
        $booking = Booking::where('booking_code', $bookingCode)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking tidak ditemukan atau bukan milik kamu.'
            ], 403);
        }

        $payment = Payment::where('booking_id', $booking->id)
            ->latest()
            ->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment untuk booking ini belum ada.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data'    => $payment->load('booking'),
        ]);
    }

    private function generatePaymentCode(): string
    {
        return 'PAY-' . strtoupper(Str::random(10));
    }
}
