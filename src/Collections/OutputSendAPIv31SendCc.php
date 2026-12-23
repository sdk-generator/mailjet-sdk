<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputSendAPIv31SendCcItem;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendCc extends TypedCollection
{
    protected OutputSendAPIv31SendCcItem $type;
}
