<?php

declare(strict_types=1);

namespace App\Security;

use App\Models\Posts\Post;
use App\Models\Users\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Only its author may change a post, as in the Symfony demo.
 *
 * @extends Voter<string, Post>
 */
final class PostVoter extends Voter
{
    public const EDIT = 'edit';
    public const DELETE = 'delete';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $subject instanceof Post && \in_array($attribute, [self::EDIT, self::DELETE], true);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        return $user instanceof User && $user->isAdmin() && (int) $subject->id_user === (int) $user->id;
    }
}
