<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\ActionStatusCampaigndraftSend;
use \TypedArray\TypedCollection;

final class PostV3CampaigndraftIdSendResponse201Data extends TypedCollection
{
    protected ActionStatusCampaigndraftSend $type;
}
