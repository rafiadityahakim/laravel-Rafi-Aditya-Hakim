<?php

namespace App\Listeners;

use App\Events\CheckoutCompleted;
use App\Jobs\SendOrderEmail;
use App\Jobs\GenerateInvoicePdf;
use App\Jobs\WriteActivityLog;
use App\Notifications\OrderConfirmation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class HandleCheckout
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CheckoutCompleted $event): void
    {
        $order = $event->order;
        // Kurangi stok (langsung, bukan queue)
        foreach ($order->items as $item) {
            $item->product->decrement('stock', $item->quantity);
        }
        // Dispatch job ke queue (background)
        SendOrderEmail::dispatch($order);
        GenerateInvoicePdf::dispatch($order);
        WriteActivityLog::dispatch($order);
        // Kirim notifikasi
        $order->user->notify(new OrderConfirmation($order));
    }
}
