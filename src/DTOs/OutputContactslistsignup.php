<?php
declare(strict_types=1);

namespace MailjetSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OutputContactslistsignup extends DTO
{
    public int $ConfirmAt;

    public string $ConfirmIp;

    public int $ContactID;

    public string $Email;

    public int $ID;

    public int $ListID;

    public int $SignupAt;

    public string $SignupIp;

    public string $SignupKey;

    public string $Source;

    public int $SourceId;
}
