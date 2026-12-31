<?php

declare(strict_types=1);

namespace App\Autocomplete;

use App\Models\Tags\Tags;
use Nip\Records\Locator\ModelLocator;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\UX\Autocomplete\AutocompleteResults;
use Symfony\UX\Autocomplete\AutocompleterInterface;

/**
 * Finds tags for the post form of the admin, at /autocomplete/tag.
 */
#[AutoconfigureTag('ux.autocompleter', ['alias' => 'tag'])]
final class TagAutocompleter implements AutocompleterInterface
{
    private const LIMIT = 20;

    public function fetchResults(string $query, int $page): AutocompleteResults
    {
        // The bundle only calls isGranted() with Symfony's SecurityBundle, and this application uses bytic/auth
        if (!app('security.authorization_checker')->isGranted('ROLE_ADMIN')) {
            throw new AccessDeniedException();
        }

        $tags = ModelLocator::get(Tags::class);
        $select = $tags->paramsToQuery()->order(['name', 'ASC'])->limit(self::LIMIT);
        $select->where('`name` LIKE ?', '%' . addcslashes($query, '%_\\') . '%');

        $results = [];
        foreach ($tags->findByQuery($select) as $tag) {
            $results[] = ['value' => $tag->name, 'text' => $tag->name];
        }

        return new AutocompleteResults($results, false);
    }

    public function isGranted(Security $security): bool
    {
        return $security->isGranted('ROLE_ADMIN');
    }
}
