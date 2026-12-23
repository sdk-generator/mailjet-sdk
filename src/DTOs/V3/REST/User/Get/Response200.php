<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\User\Get;

use \MailjetSDK\Collections\GetV3UserResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3UserResponse200Data $Data;

    public int $Total;
}
