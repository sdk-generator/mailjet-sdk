<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Csvimport\ByImportjobID\Get;

use \MailjetSDK\Collections\GetV3CsvimportIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3CsvimportIdResponse200Data $Data;

    public int $Total;
}
