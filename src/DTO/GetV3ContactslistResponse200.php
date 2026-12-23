<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactslistResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactslistResponse200Data $Data;

    public int $Total;
}
