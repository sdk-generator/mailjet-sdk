<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactslistResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactslistResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactslistResponse201Data $Data;

    public int $Total;
}
