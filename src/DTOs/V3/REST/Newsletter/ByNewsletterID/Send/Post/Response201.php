<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Send\Post;

use \MailjetSDK\Collections\PostV3NewsletterIdSendResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3NewsletterIdSendResponse201Data $Data;

    public int $Total;
}
