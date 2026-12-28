<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class NewCsvimport extends DTO
{
    public int $ErrTreshold;

    public string $ImportOptions;

    public string $Method;

    #[Required]
    public int $ContactsListID;

    #[Required]
    public int $DataID;
}
