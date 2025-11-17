<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewReportCreate extends Notification
{
    use Queueable;
    private $report_id;
    private $campaign_id;
    private $title;
    private $themonth;

    public function __construct($report_id, $campaign_id, $title, $themonth)
    {
        $this->report_id =$report_id;
        $this->campaign_id =$campaign_id;
        $this->title =$title;
        $this->themonth =$themonth;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title'=>'تقرير جديدة',
            'report_id'=>$this->report_id,
            'campaign_id'=>$this->campaign_id,
            'campaign_title'=>$this->title,
            'themonth'=>$this->themonth,
        ];
    }
}
