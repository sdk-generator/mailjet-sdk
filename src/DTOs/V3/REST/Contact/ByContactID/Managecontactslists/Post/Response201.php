<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Contact\ByContactID\Managecontactslists\Post;

use \MailjetSDK\Collections\PostV3ContactIdManagecontactslistsResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3ContactIdManagecontactslistsResponse201Data $Data;

    public int $Total;
}
