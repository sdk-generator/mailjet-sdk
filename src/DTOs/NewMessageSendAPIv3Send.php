<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \stdClass;
use \MailjetSDK\Collections\{
    NewMessageSendAPIv3SendAttachments, NewMessageSendAPIv3SendInlineAttachments, NewMessageSendAPIv3SendRecipients
};
use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Models\DTO;

final class NewMessageSendAPIv3Send extends DTO
{
    public NewMessageSendAPIv3SendAttachments $Attachments;

    public string $Bcc;

    public string $Cc;

    public string $FromEmail;

    public string $FromName;

    public stdClass $Headers;

    #[Wire('Html-part')]
    public string $HtmlPart;

    public NewMessageSendAPIv3SendInlineAttachments $Inline_attachments;

    #[Wire('Mj-CustomID'), Length(max: 64)]
    public string $MjCustomID;

    #[Wire('Mj-EventPayload')]
    public string $MjEventPayload;

    #[Wire('Mj-TemplateErrorDeliver')]
    public string $MjTemplateErrorDeliver;

    #[Wire('Mj-TemplateErrorReporting')]
    public string $MjTemplateErrorReporting;

    #[Wire('Mj-TemplateID')]
    public int $MjTemplateID;

    #[Wire('Mj-TemplateLanguage')]
    public bool $MjTemplateLanguage;

    #[Wire('Mj-campaign')]
    public string $MjCampaign;

    #[Wire('Mj-deduplicatecampaign')]
    public int $MjDeduplicatecampaign;

    #[Wire('Mj-prio')]
    public int $MjPrio;

    #[Wire('Mj-trackclick')]
    public int $MjTrackclick;

    #[Wire('Mj-trackopen')]
    public int $MjTrackopen;

    public NewMessageSendAPIv3SendRecipients $Recipients;

    public bool $Sender;

    public string $Subject;

    #[Wire('Text-part')]
    public string $TextPart;

    public string $To;

    public stdClass $Vars;
}
