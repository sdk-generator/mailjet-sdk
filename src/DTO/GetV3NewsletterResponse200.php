<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3NewsletterResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3NewsletterResponse200 extends DTO
{
    public int $Count;

    public GetV3NewsletterResponse200Data $Data;

    public int $Total;
}
