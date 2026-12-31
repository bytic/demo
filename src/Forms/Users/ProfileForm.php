<?php

declare(strict_types=1);

namespace App\Forms\Users;

use App\Models\Users\Users;
use ByTIC\Common\Forms\AbstractModelForm;
use Nip\Records\Symfony\Validator\UniqueRecord;
use Symfony\Component\Validator\Constraints\Email;

class ProfileForm extends AbstractModelForm
{
    public function initialize(): void
    {
        parent::initialize();
        $this->addInput('first_name', $this->getModelLabel('first_name'), true);
        $this->addInput('last_name', $this->getModelLabel('last_name'), true);
        $this->addInput('email', $this->getModelLabel('email'), true);
        $this->getElement('email')->setOption('constraints', [
            new Email(message: $this->getModelMessage('email.invalid')),
            new UniqueRecord(
                fields: 'email',
                manager: Users::class,
                except: $this->getModel(),
                message: $this->getModelMessage('email.used')
            ),
        ]);
        $this->addButton('save', translator()->trans('general.save'));
        $this->getButton('save')->addClass('btn-solid', 'theme-primary');
    }
}
