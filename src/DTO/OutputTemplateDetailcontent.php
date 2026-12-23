<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class OutputTemplateDetailcontent extends DTO
{
    public BaseTemplateDetailcontentHeaders $Headers;

    #[Wire('Html-part')]
    public string $HtmlPart;

    public string $MJMLContent;

    #[Wire('Text-part')]
    public string $TextPart;
}
