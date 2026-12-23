<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs\NewSendAPIv31Send\Messages;

use \stdClass;
use \MailjetSDK\Collections\{
    NewSendAPIv31SendMessagesItemAttachments, NewSendAPIv31SendMessagesItemBcc, NewSendAPIv31SendMessagesItemCc,
    NewSendAPIv31SendMessagesItemInlinedAttachments, NewSendAPIv31SendMessagesItemTo
};
use \MailjetSDK\DTOs\NewSendAPIv31Send\Messages\Item\{From, ReplyTo, Sender, TemplateErrorReporting};
use \MailjetSDK\Enums\NewSendAPIv31Send\Messages\{ItemTrackClicks, ItemTrackOpens};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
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
    public From $From;

    public string $HTMLPart;

    public stdClass $Headers;

    public NewSendAPIv31SendMessagesItemInlinedAttachments $InlinedAttachments;

    public int $Priority;

    public ReplyTo $ReplyTo;

    public Sender $Sender;

    #[Length(max: 255)]
    public string $Subject;

    public bool $TemplateErrorDeliver;

    public TemplateErrorReporting $TemplateErrorReporting;

    public int $TemplateID;

    public bool $TemplateLanguage;

    public string $TextPart;

    #[Required]
    public NewSendAPIv31SendMessagesItemTo $To;

    public ItemTrackClicks $TrackClicks;

    public ItemTrackOpens $TrackOpens;

    public string $URLTags;

    public stdClass $Variables;
}
