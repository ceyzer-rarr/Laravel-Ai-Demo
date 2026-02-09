<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

class SimpleChatAgent implements Agent
{
    use Promptable;

    public function instructions(): string
    {
        return 'You are a friendly Laravel tutor. Explain things clearly and simply.';
    }
}
