<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputBouncestatistics;
use \TypedArray\TypedCollection;

final class GetV3BouncestatisticsResponse200Data extends TypedCollection
{
    protected OutputBouncestatistics $type;
}
