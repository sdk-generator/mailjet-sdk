<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslistsignup\BySignuprequestID\Get;

use \MailjetSDK\Collections\GetV3ContactslistsignupIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3ContactslistsignupIdResponse200Data $Data;

    public int $Total;
}
