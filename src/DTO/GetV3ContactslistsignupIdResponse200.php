<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactslistsignupIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistsignupIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactslistsignupIdResponse200Data $Data;

    public int $Total;
}
