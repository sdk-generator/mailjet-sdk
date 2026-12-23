<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contactslist\ByListID\Verify\Post;

use \MailjetSDK\Collections\PostV3ContactslistIdVerifyResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3ContactslistIdVerifyResponse201Data $Data;

    public int $Total;
}
