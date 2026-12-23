<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSender;
use \TypedArray\TypedCollection;

final class PutV3SenderIdResponse200Data extends TypedCollection
{
    protected OutputSender $type;
}
