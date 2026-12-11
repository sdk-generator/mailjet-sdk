<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\NewSendAPIv31Send;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\NewSendAPIv31Send\MessagesDTO> */
final class MessagesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\NewSendAPIv31Send\MessagesDTO::class;
}
