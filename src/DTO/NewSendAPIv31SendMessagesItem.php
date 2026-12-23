<?php
declare(strict_types=1);

namespace MailjetSDK\DTO;

use \stdClass;
use \MailjetSDK\Collections\{
    NewSendAPIv31SendMessagesItemAttachments, NewSendAPIv31SendMessagesItemBcc, NewSendAPIv31SendMessagesItemCc,
    NewSendAPIv31SendMessagesItemInlinedAttachments, NewSendAPIv31SendMessagesItemTo
};
use \MailjetSDK\Enums\{TrackClicks, TrackOpens};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class NewSendAPIv31SendMessagesItem extends DTO
{
    public NewSendAPIv31SendMessagesItemAttachments $Attachments;

    public NewSendAPIv31SendMessagesItemBcc $Bcc;

    public NewSendAPIv31SendMessagesItemCc $Cc;

    public string $CustomCampaign;

    #[Length(max: 64)]
    public string $CustomID;

    public bool $DeduplicateCampaign;

    public string $EventPayload;

    #[Required]
    public NewSendAPIv31SendMessagesItemFrom $From;

    public string $HTMLPart;

    public stdClass $Headers;

    public NewSendAPIv31SendMessagesItemInlinedAttachments $InlinedAttachments;

    public int $Priority;

    public NewSendAPIv31SendMessagesItemReplyTo $ReplyTo;

    public NewSendAPIv31SendMessagesItemSender $Sender;

    #[Length(max: 255)]
    public string $Subject;

    public bool $TemplateErrorDeliver;

    public NewSendAPIv31SendMessagesItemTemplateErrorReporting $TemplateErrorReporting;

    public int $TemplateID;

    public bool $TemplateLanguage;

    public string $TextPart;

    #[Required]
    public NewSendAPIv31SendMessagesItemTo $To;

    public TrackClicks $TrackClicks;

    public TrackOpens $TrackOpens;

    public string $URLTags;

    public stdClass $Variables;
}
