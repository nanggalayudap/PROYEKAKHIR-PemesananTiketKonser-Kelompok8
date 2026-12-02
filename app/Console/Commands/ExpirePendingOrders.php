<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Batalkan pesanan pending yang melewati batas 1 jam (60 menit) dan kembalikan kuota tiket';

    public function handle(): int
    {
        $orders = Order::where('status', 'pending')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($orders as $order) {
            $order->expireIfPastDue();
        }

        $this->info("{$orders->count()} pesanan kedaluwarsa diproses.");

        return self::SUCCESS;
    }
}
