<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactslistIdManagecontactResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactslistIdManagecontactResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactslistIdManagecontactResponse201Data $Data;

    public int $Total;
}
