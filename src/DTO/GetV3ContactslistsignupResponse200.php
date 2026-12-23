<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactslistsignupResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistsignupResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactslistsignupResponse200Data $Data;

    public int $Total;
}
