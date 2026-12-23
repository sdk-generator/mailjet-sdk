<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\OutputTemplate;
use \TypedArray\TypedCollection;

final class PostV3TemplateResponse201Data extends TypedCollection
{
    protected OutputTemplate $type;
}
