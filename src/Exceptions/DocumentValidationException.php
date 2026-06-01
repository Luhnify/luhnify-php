<?php

namespace Luhnify\ValidationSdk\Exceptions;

class DocumentValidationException extends ApiException
{
    protected ?string $errors {
        get {
            return $this->errors;
        }
    }
    protected ?string $expectedFormat {
        get {
            return $this->expectedFormat;
        }
    }

    public function __construct(
        string      $message,
        int         $code = 0,
        ?string     $errors = null,
        ?string     $expectedFormat = null,
        ?\Throwable $previous = null
    )
    {
        parent::__construct($message, $code, $previous);

        $this->errors = $errors;
        $this->expectedFormat = $expectedFormat;
    }
}
