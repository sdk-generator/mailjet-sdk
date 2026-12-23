<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\V3\REST\Campaigndraft\ByDraftID\Put;

use \MailjetSDK\Collections\PutV3CampaigndraftIdResponse200Data;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public int $Count;

    public PutV3CampaigndraftIdResponse200Data $Data;

    public int $Total;
}
