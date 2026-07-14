<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

/**
 * Class PaymentService
 * @package App\Services
 *
 * Handles payment proof uploads, admin verifications, and financial reconciliation steps.
 */
class PaymentService
{
    /**
     * Upload payment proof for an order.
     *
     * @param Order $order The order.
     * @param array $data Input details (payment_method, amount).
     * @param \Illuminate\Http\UploadedFile $proofFile The uploaded image proof.
     * @return Payment
     * @throws \Throwable If database insertion fails.
     */
    public function uploadPaymentProof(Order $order, array $data, $proofFile): Payment
    {
        return DB::transaction(function () use ($order, $data, $proofFile) {
            $proofPath = $proofFile->store('payments', 'public');

            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => $data['payment_method'],
                'amount' => $data['amount'],
                'payment_proof' => $proofPath,
                'status' => 'pending'
            ]);

            // Register tracking updates
            $order->trackings()->create([
                'status' => 'pending',
                'notes' => 'Bukti pembayaran telah diunggah oleh pembeli. Menunggu konfirmasi penjual/admin.'
            ]);

            return $payment;
        });
    }

    /**
     * Approve and verify payment (Reconciliation).
     * Updates order status to 'paid'.
     *
     * @param Payment $payment
     * @param int $adminUserId The ID of the verifying admin.
     * @return void
     * @throws \Throwable If database updates fail.
     */
    public function verifyPayment(Payment $payment, int $adminUserId): void
    {
        DB::transaction(function () use ($payment, $adminUserId) {
            $payment->update([
                'status' => 'verified',
                'verified_by' => $adminUserId,
                'reconciled_at' => now()
            ]);

            $order = $payment->order;
            // If the order is currently pending, move it to paid so the seller can process it
            if ($order->status === 'pending') {
                $order->update(['status' => 'paid']);
                $order->trackings()->create([
                    'status' => 'paid',
                    'notes' => 'Pembayaran Anda telah diverifikasi oleh Admin. Pesanan siap diteruskan ke Penjual.'
                ]);
            }
        });
    }

    /**
     * Reject uploaded payment proof.
     *
     * @param Payment $payment
     * @param int $adminUserId The ID of the verifying admin.
     * @return void
     * @throws \Throwable If database update fails.
     */
    public function rejectPayment(Payment $payment, int $adminUserId): void
    {
        DB::transaction(function () use ($payment, $adminUserId) {
            $payment->update([
                'status' => 'rejected',
                'verified_by' => $adminUserId
            ]);
        });
    }
}
