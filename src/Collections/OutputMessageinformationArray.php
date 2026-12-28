<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputMessageinformation;
use \TypedArray\TypedCollection;

final class OutputMessageinformationArray extends TypedCollection
{
    protected OutputMessageinformation $type;
}
