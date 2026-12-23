<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateCsvimport extends DTO
{
    public int $ErrTreshold;

    public string $ImportOptions;

    public string $Method;

    public int $ContactsListID;

    public int $DataID;

    public string $Status;
}
