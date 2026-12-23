<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\ActionStatusCampaigndraftStatus;
use \TypedArray\TypedCollection;

final class GetV3CampaigndraftIdStatusResponse200Data extends TypedCollection
{
    protected ActionStatusCampaigndraftStatus $type;
}
