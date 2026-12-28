<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Status\Get;

use \MailjetSDK\Collections\ActionStatusNewsletterStatusArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public ActionStatusNewsletterStatusArray $Data;

    public int $Total;
}
