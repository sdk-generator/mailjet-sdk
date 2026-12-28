<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Put;

use \MailjetSDK\Collections\OutputTemplateArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputTemplateArray $Data;

    public int $Total;
}
