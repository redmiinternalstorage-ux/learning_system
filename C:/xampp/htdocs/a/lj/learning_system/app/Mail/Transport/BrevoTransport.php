<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\MessageConverter;

/**
 * Sends mail through the Brevo (Sendinblue) HTTPS API on port 443.
 *
 * Render's free plan blocks outbound SMTP (ports 25/465/587), so SMTP can
 * never connect from the live site. An HTTPS API is not affected.
 *
 * Any non-2xx response throws, so MailLogger records a real failure instead
 * of a false "success".
 */
class BrevoTransport extends AbstractTransport
{
    public function __construct(private string $apiKey)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if ($this->apiKey === '') {
            throw new TransportException('BREVO_API_KEY is not set.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $envelope = $message->getEnvelope();

        $map = fn (Address $a) => array_filter(['email' => $a->getAddress(), 'name' => $a->getName() ?: null]);

        $payload = [
            'sender'      => $map($envelope->getSender()),
            'to'          => array_map($map, $this->recipientsIn($email->getTo(), $envelope->getRecipients())),
            'subject'     => $email->getSubject() ?? '',
        ];

        if ($cc = $email->getCc())   { $payload['cc']  = array_map($map, $cc); }
        if ($bcc = $email->getBcc()) { $payload['bcc'] = array_map($map, $bcc); }
        if ($reply = $email->getReplyTo()) { $payload['replyTo'] = $map($reply[0]); }

        if ($html = $email->getHtmlBody()) { $payload['htmlContent'] = (string) $html; }
        if ($text = $email->getTextBody()) { $payload['textContent'] = (string) $text; }
        if (empty($payload['htmlContent']) && empty($payload['textContent'])) {
            $payload['textContent'] = ' ';
        }

        foreach ($email->getAttachments() as $part) {
            $payload['attachment'][] = [
                'name'    => $part->getFilename() ?? 'attachment',
                'content' => base64_encode($part->getBody()),
            ];
        }

        try {
            $response = Http::withHeaders([
                    'api-key' => $this->apiKey,
                    'accept'  => 'application/json',
                ])
                ->timeout(20)
                ->post('https://api.brevo.com/v3/smtp/email', $payload);
        } catch (\Throwable $e) {
            throw new TransportException('Brevo API unreachable: ' . $e->getMessage(), 0, $e);
        }

        if (! $response->successful()) {
            $reason = $response->json('message') ?? $response->body();
            throw new TransportException("Brevo API error ({$response->status()}): {$reason}");
        }

        if ($id = $response->json('messageId')) {
            $message->setMessageId($id);
        }
    }

    /** Use the To: header; fall back to envelope recipients if it is empty. */
    private function recipientsIn(array $to, array $envelopeRecipients): array
    {
        return $to ?: $envelopeRecipients;
    }

    public function __toString(): string
    {
        return 'brevo+api://api.brevo.com';
    }
}
