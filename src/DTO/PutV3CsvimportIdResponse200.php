<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3CsvimportIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3CsvimportIdResponse200 extends DTO
{
    public int $Count;

    public PutV3CsvimportIdResponse200Data $Data;

    public int $Total;
}
