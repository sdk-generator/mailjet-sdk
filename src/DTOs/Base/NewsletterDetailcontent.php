<?php

declare(strict_types=1);

namespace MailjetSDK\DTOs\Base;

class NewsletterDetailcontent extends \SDKGenerator\Runtime\DTO
{
    /**
     * The HTML-formatted part of the message.
     */
    #[\SDKGenerator\Runtime\Wire('Html-part')]
    public string $HtmlPart;
    /**
     * The plain text part of the message.
     */
    #[\SDKGenerator\Runtime\Wire('Text-part')]
    public string $TextPart;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'Html-part' => is_string($value) ? $this->HtmlPart = $value : parent::assignMember($name, $value),
            'Text-part' => is_string($value) ? $this->TextPart = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
