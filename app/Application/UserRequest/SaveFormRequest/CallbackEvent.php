<?php

namespace App\Application\UserRequest\SaveFormRequest;

use App\Domain\UserRequest\UserRequestModel;

final readonly class CallbackEvent
{
    public function __construct(
        public UserRequestModel $userRequestModel,
    ) {}
}
