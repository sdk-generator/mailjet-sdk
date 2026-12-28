<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Status\Get;

use \MailjetSDK\Collections\ActionStatusCampaigndraftStatusArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public ActionStatusCampaigndraftStatusArray $Data;

    public int $Total;
}
