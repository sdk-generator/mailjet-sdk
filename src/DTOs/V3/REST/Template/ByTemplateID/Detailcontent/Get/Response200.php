<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Detailcontent\Get;

use \MailjetSDK\Collections\OutputTemplateDetailcontentArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputTemplateDetailcontentArray $Data;

    public int $Total;
}
