<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputDnsCheck extends DTO
{
    public string $DKIMErrors;

    public string $DKIMRecordCurrentValue;

    public string $DKIMStatus;

    public string $SPFErrors;

    public string $SPFRecordCurrentValue;

    public string $SPFStatus;
}
