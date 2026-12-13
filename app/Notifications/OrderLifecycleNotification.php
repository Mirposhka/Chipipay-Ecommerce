<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderLifecycleNotification extends Notification
{
    use Queueable;

    private $order;
    private $headline;
    private $summary;

    public function __construct(Order $order, string $headline, string $summary)
    {
        $this->order = $order;
        $this->headline = $headline;
        $this->summary = $summary;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(config('app.name') . ' — ' . $this->headline . ' (' . $this->order->order_number . ')')
            ->greeting('Hello ' . $this->order->first_name . ',')
            ->line($this->summary)
            ->line('Order Number: ' . $this->order->order_number)
            ->line('Order Total: ₱' . number_format((float) $this->order->total_amount, 2))
            ->line('Current Status: ' . ucfirst($this->order->status) . ' · Payment: ' . ucfirst($this->order->payment_status))
            ->action('View Order Details', route('user.order.show', $this->order->id))
            ->line('Thank you for shopping with ' . config('app.name') . '.');
    }
}
