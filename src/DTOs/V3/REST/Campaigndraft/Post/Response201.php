<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\Post;

use \MailjetSDK\Collections\OutputCampaigndraftArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public OutputCampaigndraftArray $Data;

    public int $Total;
}
