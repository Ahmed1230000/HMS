<?php

namespace App\Common\Traits;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

trait FlashMessageException
{
    protected function handleException(Throwable $exception): void
    {
        report($exception);

        $message = $exception instanceof ValidationException
            ? collect($exception->errors())->flatten()->implode("\n")
            : $exception->getMessage();

        $this->dispatch(
            'notify',
            type: 'error',
            message: $message ?: 'Something went wrong. Please try again.'
        );

        $this->addError('general', $message);
    }

    public function flashValidationMessage(array $data, array $rules): array
    {
        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            $this->dispatch(
                'notify',
                type: 'error',
                message: 'Please review the form.',
                errors: $validator->errors()->all()
            );

            return [];
        }

        return $validator->validated();
    }
}
