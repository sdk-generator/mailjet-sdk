<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3MetasenderResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3MetasenderResponse201 extends DTO
{
    public int $Count;

    public PostV3MetasenderResponse201Data $Data;

    public int $Total;
}
