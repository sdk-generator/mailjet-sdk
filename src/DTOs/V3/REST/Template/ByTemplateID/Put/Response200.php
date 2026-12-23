<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Template\ByTemplateID\Put;

use \MailjetSDK\Collections\PutV3TemplateIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3TemplateIdResponse200Data $Data;

    public int $Total;
}
