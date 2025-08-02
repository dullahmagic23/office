<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Stationery;

class LowStockAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public $item;

    public function __construct(Stationery $item)
    {
        $this->item = $item;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'stationery_id' => $this->item->id,
            'name' => $this->item->name,
            'stock' => $this->item->stock,
            'message' => 'Low stock alert: ' . $this->item->name . ' has only ' . $this->item->stock . ' left.',
        ];
    }
}
