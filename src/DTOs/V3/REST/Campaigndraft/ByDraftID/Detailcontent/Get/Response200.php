<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Detailcontent\Get;

use \MailjetSDK\Collections\GetV3CampaigndraftIdDetailcontentResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public GetV3CampaigndraftIdDetailcontentResponse200Data $Data;

    public int $Total;
}
