<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Myprofile\Put;

use \MailjetSDK\Collections\OutputMyprofileArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputMyprofileArray $Data;

    public int $Total;
}
