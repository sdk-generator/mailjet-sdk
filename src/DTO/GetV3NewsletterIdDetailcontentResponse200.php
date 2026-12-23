<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3NewsletterIdDetailcontentResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3NewsletterIdDetailcontentResponse200 extends DTO
{
    public int $Count;

    public GetV3NewsletterIdDetailcontentResponse200Data $Data;

    public int $Total;
}
