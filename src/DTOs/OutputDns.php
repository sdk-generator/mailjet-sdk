<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputDns extends DTO
{
    public string $DKIMRecordName;

    public string $DKIMRecordValue;

    public string $DKIMStatus;

    public string $Domain;

    public int $ID;

    public bool $IsCheckInProgress;

    public string $LastCheckAt;

    public string $OwnerShipToken;

    public string $OwnerShipTokenRecordName;

    public string $SPFRecordValue;

    public string $SPFStatus;
}
