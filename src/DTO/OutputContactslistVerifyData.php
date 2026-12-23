<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OutputContactslistVerifyData extends DTO
{
    public int $Akid;

    public int $ContactListID;

    public int $Count;

    public string $Error;

    public int $ID;

    public string $JobEnd;

    public string $JobStart;

    public string $Method;

    public string $ResponseURL;

    public string $Status;

    public OutputContactslistVerifyDataSummary $Summary;
}
