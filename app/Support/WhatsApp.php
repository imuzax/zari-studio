<?php

namespace App\Support;

use App\Enums\OrderStatus;
use App\Models\Order;

final class WhatsApp
{
    public static function digits(?string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number ?? '') ?? '';

        if (strlen($digits) === 10) {
            return '91'.$digits;
        }

        return $digits;
    }

    public static function link(?string $number, string $message): ?string
    {
        $digits = self::digits($number);

        if ($digits === '') {
            return null;
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }

    public static function orderStatusMessage(Order $order, string $brand): string
    {
        $status = OrderStatus::tryFrom($order->status)?->label() ?? ucfirst($order->status);
        $lines = [
            'Hi '.$order->customer_name.',',
            '',
            'Your order #'.$order->order_number.' status has been updated.',
            '',
            'Status: *'.$status.'*',
        ];

        $note = trim((string) ($order->status_note ?: ''));

        if ($order->tracking_number) {
            $tracking = 'Tracking: '.$order->tracking_number;
            $note = $note !== '' ? $note."\n".$tracking : $tracking;
        }

        if ($note !== '') {
            $lines[] = '';
            $lines[] = $note;
        }

        $lines[] = '';
        $lines[] = 'Thank you for shopping with '.$brand.'!';

        return implode("\n", $lines);
    }
}
