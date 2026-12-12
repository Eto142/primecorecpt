<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminSendMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectLine;
    public string $bodyMessage;
    protected ?UploadedFile $uploadedFile;

    public function __construct(string $subjectLine, string $bodyMessage, ?UploadedFile $uploadedFile = null)
    {
        $this->subjectLine  = $subjectLine;
        $this->bodyMessage  = $bodyMessage;
        $this->uploadedFile = $uploadedFile;
    }

    public function build(): self
    {
        $mail = $this
            ->from(
                config('mail.from.address', 'support@PrimeCoreCpt.org'),
                config('mail.from.name',    'PrimeCore Capitals')
            )
            ->replyTo(
                config('mail.from.address', 'support@PrimeCoreCpt.org'),
                config('mail.from.name',    'PrimeCore Capitals')
            )
            ->subject($this->subjectLine)
            ->view('emails.admin-send')
            ->with([
                'subjectLine'  => $this->subjectLine,
                'bodyMessage'  => $this->bodyMessage,
            ]);

        if ($this->uploadedFile) {
            $mail->attach($this->uploadedFile->getRealPath(), [
                'as'   => $this->uploadedFile->getClientOriginalName(),
                'mime' => $this->uploadedFile->getMimeType(),
            ]);
        }

        return $mail;
    }
}
