<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Put;

use \MailjetSDK\Collections\PutV3NewsletterIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3NewsletterIdResponse200Data $Data;

    public int $Total;
}
