<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTOs\OutputSenderValidate;
use \TypedArray\TypedCollection;

final class PostV3SenderIdValidateResponse201Data extends TypedCollection
{
    protected OutputSenderValidate $type;
}
