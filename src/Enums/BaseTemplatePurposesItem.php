<?php
declare(strict_types=1);

namespace MailjetSDK\Enums;

enum BaseTemplatePurposesItem: string
{
    case Automation = 'automation';
    case Marketing = 'marketing';
    case Transactional = 'transactional';
}
