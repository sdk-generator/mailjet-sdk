<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv31Send;
use \TypedArray\TypedCollection;

final class PostSendV31Response201Messages extends TypedCollection
{
    protected OutputSendAPIv31Send $type;
}
