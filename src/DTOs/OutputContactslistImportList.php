<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputContactslistImportList extends DTO
{
    public string $Action;

    public int $JobID;

    public int $ListID;
}
