<?php

class PriceCalculator
{
    public function calculateTotal(Order $order): float
    {
        $total = 0;

        foreach ($order->getItems() as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $subtotal = $total;

        $discount = $order->getDiscountPercent();
        if ($discount > 0) {
            $total = $total - ($total * ($discount / 100));
        }

        if ($subtotal > 100 && !$order->isGuest()) {
            $total = $total - ($total * 0.05);
        }

        return round($total, 2);
    }
}