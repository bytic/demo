<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateBlogTables extends AbstractMigration
{
    public function change(): void
    {
        $id = ['id' => 'id', 'signed' => false];
        $foreignKey = ['signed' => false, 'null' => false];
        $cascade = ['delete' => 'CASCADE', 'update' => 'CASCADE'];

        $this->table('users', $id)
            ->addColumn('first_name', 'string', ['limit' => 100])
            ->addColumn('last_name', 'string', ['limit' => 100])
            ->addColumn('email', 'string', ['limit' => 180])
            ->addColumn('password', 'string')
            ->addColumn('role', 'string', ['limit' => 20, 'default' => 'ROLE_USER'])
            ->addColumn('last_login', 'datetime', ['null' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex('email', ['unique' => true])
            ->create();

        $this->table('posts', $id)
            ->addColumn('id_user', 'integer', $foreignKey)
            ->addColumn('title', 'string', ['limit' => 200])
            ->addColumn('slug', 'string', ['limit' => 200])
            ->addColumn('summary', 'string')
            ->addColumn('content', 'text')
            ->addColumn('published_at', 'datetime')
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex('slug', ['unique' => true])
            ->addIndex('published_at')
            ->addForeignKey('id_user', 'users', 'id', $cascade)
            ->create();

        $this->table('tags', $id)
            ->addColumn('name', 'string', ['limit' => 50])
            ->addIndex('name', ['unique' => true])
            ->create();

        // No id column: the many-to-many relation of bytic/orm only fills the two keys
        $this->table('posts_tags', ['id' => false, 'primary_key' => ['id_post', 'id_tag']])
            ->addColumn('id_post', 'integer', $foreignKey)
            ->addColumn('id_tag', 'integer', $foreignKey)
            ->addForeignKey('id_post', 'posts', 'id', $cascade)
            ->addForeignKey('id_tag', 'tags', 'id', $cascade)
            ->create();

        $this->table('comments', $id)
            ->addColumn('id_post', 'integer', $foreignKey)
            ->addColumn('id_user', 'integer', $foreignKey)
            ->addColumn('content', 'text')
            ->addColumn('created', 'datetime', ['null' => true])
            ->addForeignKey('id_post', 'posts', 'id', $cascade)
            ->addForeignKey('id_user', 'users', 'id', $cascade)
            ->create();
    }
}
