<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactmetadata\ByContactmetadataID\Put;

use \MailjetSDK\Collections\PutV3ContactmetadataIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3ContactmetadataIdResponse200Data $Data;

    public int $Total;
}
