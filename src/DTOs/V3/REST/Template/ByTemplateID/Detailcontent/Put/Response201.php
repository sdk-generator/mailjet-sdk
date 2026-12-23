<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Detailcontent\Put;

use \MailjetSDK\Collections\PutV3TemplateIdDetailcontentResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PutV3TemplateIdDetailcontentResponse201Data $Data;

    public int $Total;
}
