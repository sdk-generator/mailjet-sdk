<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputDomainstatistics;
use \TypedArray\TypedCollection;

final class GetV3DomainstatisticsResponse200Data extends TypedCollection
{
    protected OutputDomainstatistics $type;
}
