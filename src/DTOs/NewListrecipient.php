<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewListrecipient extends DTO
{
    public bool $IsUnsubscribed;

    public string $ContactAlt;

    #[Required]
    public int $ContactID;

    public string $ListAlt;

    #[Required]
    public int $ListID;
}
