<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputSenderstatistics;
use \TypedArray\TypedCollection;

final class GetV3SenderstatisticsResponse200Data extends TypedCollection
{
    protected OutputSenderstatistics $type;
}
