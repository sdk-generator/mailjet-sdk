<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactIdManagecontactslistsResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactIdManagecontactslistsResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactIdManagecontactslistsResponse201Data $Data;

    public int $Total;
}
