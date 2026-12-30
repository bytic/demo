<?php

declare(strict_types=1);

namespace App\Models\Posts;

use App\Models\Comments\Comment;
use App\Models\Tags\Tag;
use App\Models\Users\User;
use ByTIC\Common\Records\Record;
use ByTIC\DataObjects\Behaviors\Timestampable\TimestampableTrait;

/**
 * @property int $id
 * @property int $id_user
 * @property string $title
 * @property string $slug
 * @property string $summary
 * @property string $content
 * @property string $published_at
 *
 * @method User|null getUser()
 * @method iterable<Comment>|null getComments()
 * @method iterable<Tag>|null getTags()
 */
class Post extends Record
{
    use TimestampableTrait;

    protected static $createTimestamps = ['created'];
    protected static $updateTimestamps = ['modified'];

    public function getName(): string
    {
        return (string) $this->title;
    }

    public function isPublished(): bool
    {
        return strtotime((string) $this->published_at) <= time();
    }

    /**
     * The blog uses the slug in its URLs, the admin the id.
     */
    public function injectURLParams($action, $params, $module = null)
    {
        if (($module ?: request()->getModuleName()) === 'admin') {
            return parent::injectURLParams($action, $params, $module);
        }

        return ['slug' => $this->slug] + (array) $params;
    }

    /**
     * @return string[]
     */
    public function getTagNames(): array
    {
        $names = [];
        foreach ($this->getTags() ?? [] as $tag) {
            $names[] = (string) $tag->name;
        }
        sort($names);

        return $names;
    }
}
