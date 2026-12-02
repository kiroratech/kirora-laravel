<?php

declare(strict_types=1);

namespace Kirora\Laravel\Events;

/**
 * `message.replied`: The recipient replied to an SMS; Kirora doesn't keep `data()['text']`.
 */
final class MessageReplied extends KiroraWebhook
{
}
