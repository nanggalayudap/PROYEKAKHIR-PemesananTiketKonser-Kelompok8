<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\TicketType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Batalkan pesanan pending yang melewati batas 1 jam, kembalikan kuota tiket, dan hapus dokumen identitasnya';

    public function handle(): int
    {
        $ids = Order::where('status', 'pending')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        foreach ($ids as $id) {
            DB::transaction(function () use ($id) {
                $order = Order::with('tickets')->lockForUpdate()->find($id);

                if (! $order || $order->status !== 'pending') {
                    return;
                }

                $order->tickets->groupBy('ticket_type_id')->each(
                    fn ($tickets, $typeId) => TicketType::whereKey($typeId)->increment('quota', $tickets->count())
                );

                if ($order->identity_document) {
                    Storage::disk('local')->delete($order->identity_document);
                }

                $order->update(['status' => 'expired', 'identity_document' => null]);
            });
        }

        $this->info("{$ids->count()} pesanan kedaluwarsa diproses.");

        return self::SUCCESS;
    }
}
