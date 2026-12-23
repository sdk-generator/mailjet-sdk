<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputCampaign;
use \TypedArray\TypedCollection;

final class GetV3CampaignResponse200Data extends TypedCollection
{
    protected OutputCampaign $type;
}
