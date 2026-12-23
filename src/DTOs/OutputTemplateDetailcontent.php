<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \MailjetSDK\DTOs\BaseTemplateDetailcontent\Headers;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class OutputTemplateDetailcontent extends DTO
{
    public Headers $Headers;

    #[Wire('Html-part')]
    public string $HtmlPart;

    public string $MJMLContent;

    #[Wire('Text-part')]
    public string $TextPart;
}
