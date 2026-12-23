<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputSendAPIv31SendToItem;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendTo extends TypedCollection
{
    protected OutputSendAPIv31SendToItem $type;
}
