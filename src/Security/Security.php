<?php

declare(strict_types=1);

namespace App\Security;

use App\Models\Users\User;
use App\Models\Users\Users;
use Nip\Records\Locator\ModelLocator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

/**
 * Signs users in through bytic/auth and gives Symfony's security classes the current user.
 */
final class Security
{
    private bool $restored = false;

    public function __construct(private readonly TokenStorageInterface $tokens)
    {
    }

    public function user(): ?User
    {
        if (!$this->restored) {
            $this->restore();
        }
        $user = $this->tokens->getToken()?->getUser();

        return $user instanceof User ? $user : null;
    }

    public function login(string $email, string $password): ?User
    {
        $request = new Request();
        $request->request->set('_username', 'users|' . $email);
        $request->request->set('_password', $password);
        auth()->authenticateRequest($request);

        $user = auth()->currentToken()?->getUser();
        if (!$user instanceof User) {
            return null;
        }

        // A new session id, so that an id known before the login is useless after it
        request()->getSession()->migrate(true);
        $user->last_login = date('Y-m-d H:i:s');
        $user->update();
        $this->users()->setAndSaveCurrent($user);
        $this->restored = true;

        return $user;
    }

    public function logout(): void
    {
        $this->users()->setAndSaveCurrent(null);
        $this->tokens->setToken(null);
        request()->getSession()->invalidate();
        $this->restored = true;
    }

    /**
     * Reads the user again from the database: the role may have changed, or the account may be gone.
     */
    private function restore(): void
    {
        $this->restored = true;
        $id = (int) ($this->users()->getCurrent()->id ?? 0);
        $user = $id > 0 ? $this->users()->findOne($id) : null;
        if ($user instanceof User) {
            $this->tokens->setToken(new UsernamePasswordToken($user, 'main', $user->getRoles()));
        }
    }

    private function users(): Users
    {
        return ModelLocator::get(Users::class);
    }
}
