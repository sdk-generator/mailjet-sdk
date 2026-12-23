<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3NewsletterIdDetailcontentResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3NewsletterIdDetailcontentResponse200 extends DTO
{
    public int $Count;

    public PutV3NewsletterIdDetailcontentResponse200Data $Data;

    public int $Total;
}
