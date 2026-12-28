<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetV3CampaigndraftQueryParams extends DTO
{
    public int $AXTesting;

    public int $Campaign;

    public int $ContactsList;

    public string $DeliveredAt;

    public string $EditMode;

    public bool $IsArchived;

    public bool $IsCampaign;

    public bool $IsDeleted;

    public bool $IsHandled;

    public bool $IsStarred;

    public int $Limit;

    public bool $Modified;

    public int $NewsLetterTemplate;

    public int $Offset;

    public int $Segmentation;

    public string $Sort;

    public int $Status;

    public string $Subject;

    public int $Template;

    public bool $countOnly;
}
