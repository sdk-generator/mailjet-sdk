<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Importlist\Post;

use \MailjetSDK\Collections\PostV3ContactslistIdImportlistResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3ContactslistIdImportlistResponse201Data $Data;

    public int $Total;
}
