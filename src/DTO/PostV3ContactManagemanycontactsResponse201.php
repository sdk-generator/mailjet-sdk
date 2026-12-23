<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactManagemanycontactsResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactManagemanycontactsResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactManagemanycontactsResponse201Data $Data;

    public int $Total;
}
