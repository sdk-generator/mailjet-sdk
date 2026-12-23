<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputMessagestatistics;
use \TypedArray\TypedCollection;

final class GetV3MessagestatisticsResponse200Data extends TypedCollection
{
    protected OutputMessagestatistics $type;
}
