<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Listrecipientstatistics\ByListrecipientID\Get;

use \MailjetSDK\Collections\OutputListrecipientstatisticsArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputListrecipientstatisticsArray $Data;

    public int $Total;
}
