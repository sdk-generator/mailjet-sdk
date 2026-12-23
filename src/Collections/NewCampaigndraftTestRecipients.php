<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\NewCampaigndraftTest\Recipients\Item;
use \TypedArray\TypedCollection;

final class NewCampaigndraftTestRecipients extends TypedCollection
{
    protected Item $type;
}
