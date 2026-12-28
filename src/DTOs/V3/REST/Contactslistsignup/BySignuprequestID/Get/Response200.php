<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslistsignup\BySignuprequestID\Get;

use \MailjetSDK\Collections\OutputContactslistsignupArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputContactslistsignupArray $Data;

    public int $Total;
}
