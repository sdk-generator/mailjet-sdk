<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\Post;

use \MailjetSDK\Collections\OutputContactslistArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputContactslistArray $Data;

    public int $Total;
}
