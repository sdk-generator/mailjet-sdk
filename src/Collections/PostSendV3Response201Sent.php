<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSendAPIv3Send;
use \TypedArray\TypedCollection;

final class PostSendV3Response201Sent extends TypedCollection
{
    protected OutputSendAPIv3Send $type;
}
