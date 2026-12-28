<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Newsletter\ByNewsletterID\Detailcontent\Put;

use \MailjetSDK\Collections\OutputNewsletterDetailcontentArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputNewsletterDetailcontentArray $Data;

    public int $Total;
}
