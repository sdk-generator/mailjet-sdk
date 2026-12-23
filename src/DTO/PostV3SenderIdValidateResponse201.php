<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \MailjetSDK\Collections\PostV3SenderIdValidateResponse201Data;
use \SDKRuntime\Models\DTO;

final class PostV3SenderIdValidateResponse201 extends DTO
{
    public int $Count;

    public PostV3SenderIdValidateResponse201Data $Data;

    public int $Total;
}
