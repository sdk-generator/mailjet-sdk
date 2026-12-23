<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactManagemanycontactsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactManagemanycontactsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactManagemanycontactsIdResponse200Data $Data;

    public int $Total;
}
