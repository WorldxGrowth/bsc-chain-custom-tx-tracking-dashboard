<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class AddressTransactionAlertMail extends Mailable
{
    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $subject = match ($this->data['direction']) {
            'RECEIVED' => '🟢 Transaction Received',
            'SENT'     => '🔴 Transaction Sent',
            default    => '⚠️ Transaction Activity',
        };

        return $this->subject($subject)
            ->view('emails.address-transaction-alert')
            ->with(['data' => $this->data]);
    }
}
