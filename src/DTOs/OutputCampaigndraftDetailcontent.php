<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class OutputCampaigndraftDetailcontent extends DTO
{
    public stdClass $Headers;

    #[Wire('Html-part')]
    public string $HtmlPart;

    public string $MJMLContent;

    #[Wire('Text-part')]
    public string $TextPart;
}
