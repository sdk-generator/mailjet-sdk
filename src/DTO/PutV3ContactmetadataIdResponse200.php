<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ContactmetadataIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ContactmetadataIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ContactmetadataIdResponse200Data $Data;

    public int $Total;
}
