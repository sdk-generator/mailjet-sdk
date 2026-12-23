<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactResponse201Data $Data;

    public int $Total;
}
