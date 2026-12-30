<?php

declare(strict_types=1);

namespace App\Forms\Comments;

use App\Forms\AbstractModelForm;

class DetailsForm extends AbstractModelForm
{
    private const MAX_LENGTH = 10000;

    public function initialize(): void
    {
        parent::initialize();
        $this->addTextarea('content', $this->getModelLabel('content'), true);
        $this->getElement('content')->setAttrib('rows', 4);
    }

    public function processValidation(): void
    {
        parent::processValidation();
        $length = mb_strlen($this->text('content'));
        if ($length > 0 && $length < 5) {
            $this->addInputModelError('content', 'content.short');
        } elseif ($length > self::MAX_LENGTH) {
            $this->addInputModelError('content', 'content.long');
        }
    }

    protected function modelFields(): array
    {
        return ['content'];
    }
}
