<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputMetasender;
use \TypedArray\TypedCollection;

final class PostV3MetasenderResponse201Data extends TypedCollection
{
    protected OutputMetasender $type;
}
