<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3NewsletterIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3NewsletterIdResponse200 extends DTO
{
    public int $Count;

    public PutV3NewsletterIdResponse200Data $Data;

    public int $Total;
}
