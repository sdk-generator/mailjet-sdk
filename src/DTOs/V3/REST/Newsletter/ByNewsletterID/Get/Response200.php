<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Get;

use \MailjetSDK\Collections\OutputNewsletterArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputNewsletterArray $Data;

    public int $Total;
}
