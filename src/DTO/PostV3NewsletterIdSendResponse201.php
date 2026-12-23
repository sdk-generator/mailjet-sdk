<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3NewsletterIdSendResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3NewsletterIdSendResponse201 extends DTO
{
    public int $Count;

    public PostV3NewsletterIdSendResponse201Data $Data;

    public int $Total;
}
