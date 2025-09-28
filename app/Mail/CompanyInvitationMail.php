<?php

namespace App\Mail;

use App\Models\CompanyInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompanyInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invitation;
    public $url;
    public function __construct(CompanyInvitation $invitation, string $url)
    {
        $this->invitation = $invitation;
        $this->url = $url;
    }

    public function build()
    {
        return $this->subject(__('messages.company_invitation'))
            ->view('emails.invitation')
            ->with([
                'invitationLink' => $this->url,
            ]);
    }
}
