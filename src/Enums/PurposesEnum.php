<?php

declare(strict_types=1);

namespace MailjetSDK\Enums;

/**
 * Used by:
 * - BaseTemplate.PurposesItem
 */
enum PurposesEnum: string
{
    case Automation = 'automation';
    case Marketing = 'marketing';
    case Transactional = 'transactional';
}
