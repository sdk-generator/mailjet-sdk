<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class NewNewsletterDetailcontent extends DTO
{
    #[Wire('Html-part')]
    public string $HtmlPart;

    #[Wire('Text-part')]
    public string $TextPart;
}
