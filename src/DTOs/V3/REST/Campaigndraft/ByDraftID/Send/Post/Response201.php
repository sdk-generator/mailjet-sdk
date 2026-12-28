<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Send\Post;

use \MailjetSDK\Collections\ActionStatusCampaigndraftSendArray;
use \SDKRuntime\Models\DTO;

final class Response201 extends DTO
{
    public int $Count;

    public ActionStatusCampaigndraftSendArray $Data;

    public int $Total;
}
