<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Importlist\ByJobID\Get;

use \MailjetSDK\Collections\GetV3ContactslistIdImportlistIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ContactslistIdImportlistIdResponse200Data $Data;

    public int $Total;
}
