<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3TemplateIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3TemplateIdResponse200 extends DTO
{
    public int $Count;

    public GetV3TemplateIdResponse200Data $Data;

    public int $Total;
}
