<?php
declare(strict_types=1);

namespace MailjetSDK\Collections;

use \MailjetSDK\DTO\ActionStatusNewsletterSend;
use \TypedArray\TypedCollection;

final class PostV3NewsletterIdSendResponse201Data extends TypedCollection
{
    protected ActionStatusNewsletterSend $type;
}
