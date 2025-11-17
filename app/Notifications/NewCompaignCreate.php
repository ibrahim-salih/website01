<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCompaignCreate extends Notification
{
    use Queueable;
    private $campaign_id;
    private $campaign_name;

    public function __construct($campaign_id, $campaign_name)
    {
        $this->campaign_id =$campaign_id;
        $this->campaign_name =$campaign_name;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title'=>'حملة جديدة',
            'campaign_id'=>$this->campaign_id,
            'campaign_name'=>$this->campaign_name,
        ];
    }

}
