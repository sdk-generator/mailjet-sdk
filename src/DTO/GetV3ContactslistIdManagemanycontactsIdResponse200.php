<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\GetV3ContactslistIdManagemanycontactsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class GetV3ContactslistIdManagemanycontactsIdResponse200 extends DTO
{
    public int $Count;

    public GetV3ContactslistIdManagemanycontactsIdResponse200Data $Data;

    public int $Total;
}
