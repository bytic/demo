<?php

declare(strict_types=1);

namespace App\Models\Posts;

use App\Models\Tags\Tag;
use ByTIC\Common\Records\Records;
use ByTIC\DataObjects\Behaviors\Timestampable\TimestampableManagerTrait;
use Nip\Database\Query\Select;
use Symfony\Component\String\Slugger\AsciiSlugger;

/**
 * @method Post      getNew($data = [])
 * @method Post|null findOne($id)
 * @method Post|null findOneBySlug(string $slug)
 */
class Posts extends Records
{
    use TimestampableManagerTrait;

    public const PAGE_SIZE = 5;

    protected function initRelations(): void
    {
        parent::initRelations();
        $this->belongsTo('User');
        $this->hasMany('Comments');
        $this->hasAndBelongsToMany('Tags');
    }

    /**
     * Posts visible to visitors, newest first.
     */
    public function newPublishedQuery(?Tag $tag = null, string $search = ''): Select
    {
        $query = $this->paramsToQuery();
        $query->where('`posts`.`published_at` <= ?', date('Y-m-d H:i:s'));

        if (null !== $tag) {
            $query->where('`posts`.`id` IN (SELECT `id_post` FROM `posts_tags` WHERE `id_tag` = ?)', $tag->id);
        }
        foreach (array_filter(explode(' ', $search), static fn (string $term) => mb_strlen($term) > 1) as $term) {
            $query->where('`posts`.`title` LIKE ?', '%' . addcslashes($term, '%_\\') . '%');
        }

        return $query->order(['published_at', 'DESC']);
    }

    /**
     * A slug that no other post uses.
     */
    public function uniqueSlug(string $title, int $exceptId = 0): string
    {
        $base = (new AsciiSlugger())->slug($title)->lower()->truncate(190)->trim('-')->toString() ?: 'post';
        $slug = $base;
        for ($i = 2; ($found = $this->findOneBySlug($slug)) && (int) $found->id !== $exceptId; ++$i) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }

    /**
     * @param array<string, mixed> $params
     */
    protected function hasAndBelongsToMany(string $name, array $params = []): mixed
    {
        return $this->HABTM($name, $params);
    }
}
