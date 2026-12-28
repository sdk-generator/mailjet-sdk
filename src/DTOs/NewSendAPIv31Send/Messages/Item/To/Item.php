<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\To;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $Email;

    public string $Name;
}
