<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSender;
use \TypedArray\TypedCollection;

final class GetV3SenderIdResponse200Data extends TypedCollection
{
    protected OutputSender $type;
}
