<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputMessagehistory;
use \TypedArray\TypedCollection;

final class GetV3MessagehistoryIdResponse200Data extends TypedCollection
{
    protected OutputMessagehistory $type;
}
