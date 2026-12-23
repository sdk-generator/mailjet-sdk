<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3TemplateIdDetailcontentResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3TemplateIdDetailcontentResponse200 extends DTO
{
    public int $Count;

    public GetV3TemplateIdDetailcontentResponse200Data $Data;

    public int $Total;
}
