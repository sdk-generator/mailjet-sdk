<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactslistIdVerifyIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistIdVerifyIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactslistIdVerifyIdResponse200Data $Data;

    public int $Total;
}
