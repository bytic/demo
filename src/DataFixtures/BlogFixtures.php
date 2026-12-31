<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Models\Comments\Comments;
use App\Models\Posts\Posts;
use App\Models\Tags\Tags;
use App\Models\Users\User;
use App\Models\Users\Users;
use Nip\Records\Locator\ModelLocator;

/**
 * The same content on every run, so that tests can rely on it.
 */
final class BlogFixtures
{
    private const PASSWORD = 'kitten';

    private const USERS = [
        ['Jane', 'Doe', 'jane@example.com', User::ROLE_ADMIN],
        ['Tom', 'Doe', 'tom@example.com', User::ROLE_ADMIN],
        ['John', 'Doe', 'john@example.com', User::ROLE_DEFAULT],
    ];

    /** Title and tags, newest first. */
    private const POSTS = [
        ['Welcome to the ByTIC demo', ['bytic', 'symfony']],
        ['One kernel, two kinds of controllers', ['http', 'symfony']],
        ['Finding records with the ORM', ['orm', 'database']],
        ['Forms that fill in your models', ['forms', 'orm']],
        ['Sessions built on Symfony storage', ['http', 'session']],
        ['Loading Symfony bundles', ['bundles', 'symfony']],
        ['Building an admin area with admin-base', ['admin', 'bytic']],
        ['Translations for every model', ['bytic', 'translation']],
        ['Sending mail when something happens', ['events', 'mail']],
        ['Routes: literal, standard and Symfony', ['http', 'routing']],
        ['Migrations with Phinx', ['database', 'migrations']],
        ['Filtering lists in the admin', ['admin', 'orm']],
        ['Signing in with the auth package', ['auth', 'symfony']],
        ['Writing console commands', ['bytic', 'console']],
        ['Themes and view folders', ['bytic', 'views']],
        ['What to expect from version 3', ['bytic', 'symfony']],
    ];

    private const COMMENTS = [
        'Thanks, this is exactly the example I was looking for.',
        'Works for me on PHP 8.3. I will try 8.4 next.',
        'Could you also show how to do this in an existing application?',
    ];

    public function load(): void
    {
        $users = ModelLocator::get(Users::class);
        $posts = ModelLocator::get(Posts::class);
        $tags = ModelLocator::get(Tags::class);
        $comments = ModelLocator::get(Comments::class);

        // Deleting a user or a post also deletes what belongs to it
        foreach ([$users, $tags] as $manager) {
            $query = $manager->newDeleteQuery();
            $query->where('id > ?', 0);
            $query->execute();
        }

        $people = [];
        foreach (self::USERS as [$firstName, $lastName, $email, $role]) {
            $user = $users->getNew()->fill([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'role' => $role,
            ]);
            $user->hashPassword(self::PASSWORD);
            $user->insert();
            $people[] = $user;
        }

        foreach (self::POSTS as $i => [$title, $tagNames]) {
            $post = $posts->getNew()->fill([
                'id_user' => $people[$i % 2]->id,
                'title' => $title,
                'slug' => $posts->uniqueSlug($title),
                'summary' => $title . ': a short example taken from this demo application.',
                'content' => $this->content($title),
                'published_at' => date('Y-m-d H:i:s', strtotime("-{$i} days -1 hour")),
            ]);
            $post->insert();
            $tags->syncPost($post, $tagNames);

            foreach (\array_slice(self::COMMENTS, 0, $i % 4) as $text) {
                $comments->getNew()->fill(['id_post' => $post->id, 'id_user' => $people[2]->id, 'content' => $text])->insert();
            }
        }
    }

    private function content(string $title): string
    {
        return <<<MARKDOWN
            This post is part of the demo content. Its text is **Markdown**, stored as written and turned into
            HTML when the page is shown.

            ## {$title}

            * the model lives in `src/Models/`
            * the controllers live in `src/Modules/`, one folder per module
            * the pages live in the `views/` folder of each module

            Sign in as an administrator to edit this post, or as a normal user to comment on it.
            MARKDOWN;
    }
}
