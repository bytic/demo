<?php

declare(strict_types=1);

namespace App\Models\Users;

use ByTIC\Auth\Models\Users\Traits\AbstractUserTrait;
use ByTIC\Auth\Users\UserInterface;
use ByTIC\Common\Records\Record;
use ByTIC\Notifications\Notifiable;

/**
 * @property int    $id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $role
 */
class User extends Record implements UserInterface
{
    use AbstractUserTrait;
    use Notifiable;

    public function getName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getRoles(): array
    {
        return array_values(array_unique([self::ROLE_DEFAULT, (string) $this->role]));
    }

    public function hasRole($role): bool
    {
        return \in_array($role, $this->getRoles(), true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }
}
