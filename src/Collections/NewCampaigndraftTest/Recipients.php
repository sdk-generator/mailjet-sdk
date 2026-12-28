<?php
declare(strict_types=1);

namespace MailjetSDK\Collections\NewCampaigndraftTest;

use \MailjetSDK\DTOs\NewCampaigndraftTest\Recipients\Item;
use \TypedArray\TypedCollection;

final class Recipients extends TypedCollection
{
    protected Item $type;
}
