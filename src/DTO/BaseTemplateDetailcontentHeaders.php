<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class BaseTemplateDetailcontentHeaders extends DTO
{
    public string $From;

    #[Wire('Reply-to')]
    public string $ReplyTo;

    public string $Subject;
}
