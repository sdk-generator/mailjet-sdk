<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewContactslistImportList extends DTO
{
    #[Required]
    public string $Action;

    #[Required]
    public int $ListID;
}
