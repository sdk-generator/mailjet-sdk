<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PutV3ContactslistIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class PutV3ContactslistIdResponse200 extends DTO
{
    public int $Count;

    public PutV3ContactslistIdResponse200Data $Data;

    public int $Total;
}
