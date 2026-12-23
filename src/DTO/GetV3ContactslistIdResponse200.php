<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactslistIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactslistIdResponse200Data $Data;

    public int $Total;
}
