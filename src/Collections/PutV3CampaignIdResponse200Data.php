<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputCampaign;
use \TypedArray\TypedCollection;

final class PutV3CampaignIdResponse200Data extends TypedCollection
{
    protected OutputCampaign $type;
}
