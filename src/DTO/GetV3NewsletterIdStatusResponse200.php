<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3NewsletterIdStatusResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3NewsletterIdStatusResponse200 extends DTO
{
    public int $Count;

    public GetV3NewsletterIdStatusResponse200Data $Data;

    public int $Total;
}
