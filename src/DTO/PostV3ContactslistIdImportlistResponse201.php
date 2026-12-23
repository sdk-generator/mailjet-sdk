<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactslistIdImportlistResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactslistIdImportlistResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactslistIdImportlistResponse201Data $Data;

    public int $Total;
}
