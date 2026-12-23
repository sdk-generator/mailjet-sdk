<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactslistIdManagemanycontactsResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactslistIdManagemanycontactsResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactslistIdManagemanycontactsResponse201Data $Data;

    public int $Total;
}
