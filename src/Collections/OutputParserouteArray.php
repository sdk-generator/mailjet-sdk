<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputParseroute;
use \TypedArray\TypedCollection;

final class OutputParserouteArray extends TypedCollection
{
    protected OutputParseroute $type;
}
