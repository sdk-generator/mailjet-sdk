<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputRecipientEsp;
use \TypedArray\TypedCollection;

final class GetV3StatisticsRecipientEspResponse200Data extends TypedCollection
{
    protected OutputRecipientEsp $type;
}
