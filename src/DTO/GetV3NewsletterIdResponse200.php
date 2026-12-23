<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3NewsletterIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3NewsletterIdResponse200 extends DTO
{
    public int $Count;

    public GetV3NewsletterIdResponse200Data $Data;

    public int $Total;
}
