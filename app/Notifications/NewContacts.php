<?php

namespace App\Notifications;
use App\Customer;
use App\Contacts;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewContacts extends Notification
{
    use Queueable;

    protected $contacts,$data;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Contacts $customer , $data)
    {
        $this->contacts = $customer;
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
            'id' => $this->contacts->id,
            'data' => $this->contacts,
            'type' => $this->data['type']
        ];
    }
}
