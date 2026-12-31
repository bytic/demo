<?php

declare(strict_types=1);

namespace App\Models\Comments;

use App\Models\Posts\Post;
use App\Models\Users\User;
use ByTIC\Common\Records\Record;
use ByTIC\DataObjects\Behaviors\Timestampable\TimestampableTrait;

/**
 * @property int    $id
 * @property int    $id_post
 * @property int    $id_user
 * @property string $content
 * @property string $created
 *
 * @method User|null getUser()
 * @method Post|null getPost()
 */
class Comment extends Record
{
    use TimestampableTrait;

    /** @var string[] */
    protected static $createTimestamps = ['created'];
    /** @var string[] */
    protected static $updateTimestamps = [];

    public function getName(): string
    {
        return mb_strimwidth((string) $this->content, 0, 60, '…');
    }
}
