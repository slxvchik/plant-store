<?php

namespace App\Services;

use App\Application\UserRequest\SaveFormRequest\CallbackEvent;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class SendMailCallbackRequestService
{
    public function __construct(
        private Mailer $mailer,
    ) {}

    public function __invoke(CallbackEvent $callbackEvent): void
    {
        $userRequest = $callbackEvent->userRequestModel;

        $e = static fn (mixed $value): string => htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $html = <<<HTML
            <p>Был запрошен обратный звонок с сайта <strong>Деулино Сад</strong>.</p>
            <p><strong>Контактные данные пользователя:</strong></p>
            <ul>
                <li>Id заявки: {$e($userRequest->id->value)}</li>
                <li>Название формы: {$e($userRequest->formName)}</li>
                <li>ФИО: {$e($userRequest->FIO)}</li>
                <li>Телефон: {$e($userRequest->phone)}</li>
                <li>Почта: {$e($userRequest->email)}</li>
                <li>Комментарий: {$e($userRequest->comment)}</li>
            </ul>
        HTML;

        try {
            $this->mailer->html($html, function (Message $message): void {
                $message
                    ->to(config('mail.reply_to.address'), config('mail.reply_to.name'))
                    ->subject('Новая заявка на обратный звонок');
            });
        } catch (Throwable $exception) {
            Log::error('Ошибка при отправке письма по заявке', [
                'request_id' => $userRequest->id->value,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
