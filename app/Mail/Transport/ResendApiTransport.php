<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\MessageConverter;

/**
 * Send email through the Resend HTTP API using Laravel's HTTP client.
 *
 * This avoids SMTP entirely, so firewalled servers that block ports
 * 25/465/587 can still send mail over HTTPS (port 443).
 */
class ResendApiTransport extends AbstractTransport
{
    private const ENDPOINT = 'https://api.resend.com/emails';

    public function __construct(private readonly string $apiKey)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $payload = [
            'from' => $this->formatAddress($message->getEnvelope()->getSender()),
            'to' => $this->formatAddresses($email->getTo()),
            'subject' => $email->getSubject() ?? '',
        ];

        if ($email->getCc()) {
            $payload['cc'] = $this->formatAddresses($email->getCc());
        }

        if ($email->getBcc()) {
            $payload['bcc'] = $this->formatAddresses($email->getBcc());
        }

        if ($email->getReplyTo()) {
            $payload['reply_to'] = $this->formatAddress($email->getReplyTo()[0]);
        }

        $html = $email->getHtmlBody();
        $text = $email->getTextBody();

        if ($html) {
            $payload['html'] = is_resource($html) ? stream_get_contents($html) : (string) $html;
        }

        if ($text) {
            $payload['text'] = is_resource($text) ? stream_get_contents($text) : (string) $text;
        }

        $response = Http::withToken($this->apiKey)
            ->acceptJson()
            ->timeout(15)
            ->post(self::ENDPOINT, $payload);

        if ($response->failed()) {
            throw new \RuntimeException('Resend API error: '.$response->json('message', $response->status()));
        }
    }

    public function __toString(): string
    {
        return 'resend-api';
    }

    private function formatAddress(Address $address): string
    {
        return $address->getName()
            ? "{$address->getName()} <{$address->getAddress()}>"
            : $address->getAddress();
    }

    /**
     * @param  Address[]  $addresses
     * @return string[]
     */
    private function formatAddresses(array $addresses): array
    {
        return array_map(fn (Address $a) => $this->formatAddress($a), $addresses);
    }
}
