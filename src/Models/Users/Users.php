<?php

declare(strict_types=1);

namespace App\Models\Users;

use ByTIC\Auth\Models\Users\Traits\AbstractUsersTrait;
use ByTIC\Common\Records\Records;

/**
 * @method User      getNew($data = [])
 * @method User|null findOne($id)
 * @method User|null findOneByEmail(string $email)
 */
class Users extends Records
{
    use AbstractUsersTrait;

    protected function initRelations(): void
    {
        parent::initRelations();
        $this->hasMany('Posts');
        $this->hasMany('Comments');
    }

    /**
     * Only the session remembers the user. The demo has no "remember me" cookie.
     *
     * @return string[]
     */
    protected function getPersistentDataEnginesTypes(): array
    {
        return ['session'];
    }
}
