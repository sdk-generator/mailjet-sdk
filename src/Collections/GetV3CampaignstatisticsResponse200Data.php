<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputCampaignstatistics;
use \TypedArray\TypedCollection;

final class GetV3CampaignstatisticsResponse200Data extends TypedCollection
{
    protected OutputCampaignstatistics $type;
}
