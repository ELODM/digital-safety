<?php

namespace App\Mail;

use App\Models\Risk;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RiskAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $risk;

    /**
     * Create a new message instance.
     */
    public function __construct(Risk $risk)
    {
        $this->risk = $risk;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('🚨 Nouvelle alerte de risque critique')
                    ->view('emails.risk-alert')  // Assure-toi que ce fichier existe
                    ->with([
                        'risk' => $this->risk,
                    ]);
    }
}
