<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3TemplateIdDetailcontentResponse201Data;
use \SDKRuntime\Models\DTO;

final class PutV3TemplateIdDetailcontentResponse201 extends DTO
{
    public int $Count;

    public PutV3TemplateIdDetailcontentResponse201Data $Data;

    public int $Total;
}
