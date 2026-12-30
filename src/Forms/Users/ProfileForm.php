<?php

declare(strict_types=1);

namespace App\Forms\Users;

use App\Forms\AbstractModelForm;

class ProfileForm extends AbstractModelForm
{
    public function initialize(): void
    {
        parent::initialize();
        $this->addInput('first_name', $this->getModelLabel('first_name'), true);
        $this->addInput('last_name', $this->getModelLabel('last_name'), true);
        $this->addInput('email', $this->getModelLabel('email'), true);
        $this->addButton('save', translator()->trans('general.save'));
        $this->getButton('save')->addClass('btn-solid', 'theme-primary');
    }

    public function processValidation(): void
    {
        parent::processValidation();
        $email = $this->text('email');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addInputModelError('email', 'email.invalid');

            return;
        }
        $other = $this->getModelManager()->findOneByEmail($email);
        if ($other && (int) $other->id !== (int) $this->getModel()->id) {
            $this->addInputModelError('email', 'email.used');
        }
    }

    protected function modelFields(): array
    {
        return ['first_name', 'last_name', 'email'];
    }
}
