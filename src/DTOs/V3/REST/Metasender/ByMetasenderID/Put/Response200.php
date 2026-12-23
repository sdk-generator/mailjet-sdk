<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Metasender\ByMetasenderID\Put;

use \MailjetSDK\Collections\PutV3MetasenderIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3MetasenderIdResponse200Data $Data;

    public int $Total;
}
