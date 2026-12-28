<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\ActionStatusNewsletterSend;
use \TypedArray\TypedCollection;

final class ActionStatusNewsletterSendArray extends TypedCollection
{
    protected ActionStatusNewsletterSend $type;
}
