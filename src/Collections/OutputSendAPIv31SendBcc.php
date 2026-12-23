<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputSendAPIv31SendBccItem;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendBcc extends TypedCollection
{
    protected OutputSendAPIv31SendBccItem $type;
}
