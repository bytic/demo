<?php

declare(strict_types=1);

namespace App\Models\Tags;

use App\Models\Posts\Post;
use ByTIC\Common\Records\Records;

/**
 * @method Tag|null findOneByName(string $name)
 */
class Tags extends Records
{
    /**
     * Makes the tags of a post equal to these names. New tags are created.
     *
     * @param string[] $names
     */
    public function syncPost(Post $post, array $names): void
    {
        $relation = $post->newRelation('Tags');
        $tags = $relation->newCollection();

        foreach (array_unique(array_filter(array_map('trim', $names))) as $name) {
            $tag = $this->findOneByName($name);
            if (!$tag) {
                $tag = $this->getNew()->fill(['name' => $name]);
                $tag->insert();
            }
            $tags->add($tag);
        }

        $relation->setResults($tags);
        $relation->save();
    }
}
