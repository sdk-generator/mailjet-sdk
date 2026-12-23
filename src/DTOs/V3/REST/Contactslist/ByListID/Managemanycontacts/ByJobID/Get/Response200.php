<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Managemanycontacts\ByJobID\Get;

use \MailjetSDK\Collections\GetV3ContactslistIdManagemanycontactsIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ContactslistIdManagemanycontactsIdResponse200Data $Data;

    public int $Total;
}
