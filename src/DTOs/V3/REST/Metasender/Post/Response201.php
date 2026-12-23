<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Metasender\Post;

use \MailjetSDK\Collections\PostV3MetasenderResponse201Data;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public PostV3MetasenderResponse201Data $Data;

    public int $Total;
}
