<?php

namespace App\Notifications;

use App\Customer;
use App\Orders;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewOrders extends Notification
{
    use Queueable;

    protected $orders,$data;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Orders $orders , $data)
    {
        $this->orders = $orders;
        $this->data = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }


    public function toArray($notifiable)
    {
        return [

            'title_ar' => $this->data['title_ar'],
            'title_tr' => $this->data['title_tr'],
            'id' => $this->orders->id,
            'data' => $this->orders,
            'type' => 0
        ];
    }
}
