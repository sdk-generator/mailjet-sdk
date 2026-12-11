<?php

declare(strict_types=1);

namespace MailjetSDK\Collections\NewMessageSendAPIv3Send;

/** @extends \TypedArray\TypedArray<\MailjetSDK\DTOs\NewMessageSendAPIv3Send\RecipientsDTO> */
final class RecipientsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \MailjetSDK\DTOs\NewMessageSendAPIv3Send\RecipientsDTO::class;
}
