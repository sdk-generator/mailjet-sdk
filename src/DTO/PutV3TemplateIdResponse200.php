<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3TemplateIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3TemplateIdResponse200 extends DTO
{
    public int $Count;

    public PutV3TemplateIdResponse200Data $Data;

    public int $Total;
}
