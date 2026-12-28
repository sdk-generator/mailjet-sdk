<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Detailcontent\Get;

use \MailjetSDK\Collections\OutputCampaigndraftDetailcontentArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public OutputCampaigndraftDetailcontentArray $Data;

    public int $Total;
}
