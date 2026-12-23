<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contact\ByContactID\Put;

use \MailjetSDK\Collections\PutV3ContactIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3ContactIdResponse200Data $Data;

    public int $Total;
}
