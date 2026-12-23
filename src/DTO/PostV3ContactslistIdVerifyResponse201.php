<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ContactslistIdVerifyResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ContactslistIdVerifyResponse201 extends DTO
{
    public int $Count;

    public PostV3ContactslistIdVerifyResponse201Data $Data;

    public int $Total;
}
