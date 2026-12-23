<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputCsvimport extends DTO
{
    public int $ErrTreshold;

    public string $ImportOptions;

    public string $Method;

    public string $AliveAt;

    public int $ContactsListID;

    public int $Count;

    public int $Current;

    public int $DataID;

    public int $Errcount;

    public int $ID;

    public string $JobEnd;

    public string $JobStart;

    public string $RequestAt;

    public string $Status;
}
