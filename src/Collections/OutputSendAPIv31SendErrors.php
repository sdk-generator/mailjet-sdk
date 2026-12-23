<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputSendAPIv31SendErrorsItem;
use \TypedArray\TypedCollection;

final class OutputSendAPIv31SendErrors extends TypedCollection
{
    protected OutputSendAPIv31SendErrorsItem $type;
}
