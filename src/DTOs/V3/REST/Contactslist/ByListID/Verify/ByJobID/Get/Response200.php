<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Verify\ByJobID\Get;

use \MailjetSDK\Collections\GetV3ContactslistIdVerifyIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ContactslistIdVerifyIdResponse200Data $Data;

    public int $Total;
}
