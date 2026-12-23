<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ContactdataIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ContactdataIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ContactdataIdResponse200Data $Data;

    public int $Total;
}
