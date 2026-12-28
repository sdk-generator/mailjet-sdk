<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Test\Post;

use \MailjetSDK\Collections\ActionStatusCampaigndraftTestArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public ActionStatusCampaigndraftTestArray $Data;

    public int $Total;
}
