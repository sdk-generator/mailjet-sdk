<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3ListrecipientResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3ListrecipientResponse201 extends DTO
{
    public int $Count;

    public PostV3ListrecipientResponse201Data $Data;

    public int $Total;
}
