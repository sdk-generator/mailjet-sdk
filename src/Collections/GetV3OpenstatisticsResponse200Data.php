<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputOpenstatistics;
use \TypedArray\TypedCollection;

final class GetV3OpenstatisticsResponse200Data extends TypedCollection
{
    protected OutputOpenstatistics $type;
}
