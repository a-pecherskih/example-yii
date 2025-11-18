<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%blogs}}`.
 */
class m250929_130703_create_blogs_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%blog_categories}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull()->comment('Наименование'),
            'slug' => $this->string()->notNull()->unique()->comment('Slug')->unique(),
            'is_active' => $this->boolean()->defaultValue(false)->comment('Активность'),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('{{%blog_tags}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull()->comment('Наименование'),
            'slug' => $this->string()->notNull()->unique()->comment('Slug')->unique(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('{{%blogs}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull()->comment('Наименование'),
            'slug' => $this->string()->notNull()->unique()->comment('Slug')->unique(),
            'is_active' => $this->boolean()->defaultValue(0),
            'is_archive' => $this->boolean()->defaultValue(0),
            'is_event' => $this->boolean()->defaultValue(0),
            'event_from' => $this->dateTime()->null(),
            'event_to' => $this->dateTime()->null(),
            'sort' => $this->integer()->defaultValue(500),
            'preview_picture' => $this->integer()->null(),
            'preview_text' => $this->text()->comment('Предварительное описание'),
            'detail_picture' => $this->integer()->null(),
            'detail_text' => $this->text()->comment('Детальное описание'),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-blogs-preview_picture',
            'blogs',
            'preview_picture',
            'files',
            'id',
            'SET NULL'
        );

        $this->addForeignKey(
            'fk-blogs-detail_picture',
            'blogs',
            'detail_picture',
            'files',
            'id',
            'SET NULL'
        );

        $this->createTable('{{%blog_blog_category}}', [
            'id' => $this->primaryKey(),
            'blog_id' => $this->integer()->notNull()->comment('Пост'),
            'category_id' => $this->integer()->notNull()->comment('Категория'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex(
            '{{%idx-unique-blog_blog_category}}',
            '{{%blog_blog_category}}',
            ['blog_id', 'category_id'],
            true
        );

        $this->addForeignKey(
            'fk-blog_blog_category-blog_id',
            'blog_blog_category',
            'blog_id',
            'blogs',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-blog_blog_category-category_id',
            'blog_/home/yellowgreen/subwork/example/yii/migrationsblog_category',
            'category_id',
            'blog_categories',
            'id',
            'CASCADE'
        );

        $this->createTable('{{%blog_blog_tag}}', [
            'id' => $this->primaryKey(),
            'blog_id' => $this->integer()->notNull()->comment('Пост'),
            'tag_id' => $this->integer()->notNull()->comment('Тег'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex(
            '{{%idx-unique-blog_blog_tag}}',
            '{{%blog_blog_tag}}',
            ['blog_id', 'tag_id'],
            true
        );

        $this->addForeignKey(
            'fk-blog_blog_tag-blog_id',
            'blog_blog_tag',
            'blog_id',
            'blogs',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-b/home/yellowgreen/subwork/example/yii/migrationslog_blog_tag-tag_id',
            'blog_blog_tag',
            'tag_id',
            'blog_tags',
            'id',
            'CASCADE'
        );

        $this->createTable('{{%blog_visitors}}', [
            'id' => $this->primaryKey(),
            'blog_id' => $this->integer()->notNull(),
            'user_ip' => $this->bigInteger()->notNull(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex(
            '{{%idx-unique-blog_visitors}}',
            '{{%blog_visitors}}',
            ['blog_id', 'user_ip'],
            true
        );

        $this->addForeignKey(
            'fk-blog_visitors-blog_id',
            'blog_visitors',
            'blog_id',
            'blogs',
            'id',
            'CASCADE'
        );

        $this->createTable('{{%blog_likes}}', [
            'id' => $this->primaryKey(),
            'blog_id' => $this->integer()->notNull(),
            'user_ip' => $this->bigInteger()->notNull(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex(
            '{{%idx-unique-blog_likes}}',
            '{{%blog_likes}}',
            ['blog_id', 'user_ip'],
            true
        );

        $this->addForeignKey(
            'fk-blog_likes-blog_id',
            'blog_likes',
            'blog_id',
            'blogs',
            'id',
            'CASCADE'
        );

        $this->createTable('{{%blog_gallery}}', [
            'id' => $this->primaryKey(),
            'blog_id' => $this->integer()->notNull(),
            'file_id' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex(
            '{{%idx-unique-blog_gallery}}',
            '{{%blog_gallery}}',
            ['blog_id', 'file_id'],
            true
        );

        $this->addForeignKey(
            'fk-blog_gallery-blog_id',
            'blog_gallery',
            'blog_id',
            'blogs',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-blog_gallery-file_id',
            'blog_gallery',
            'file_id',
            'files',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%blog_gallery}}');
        $this->dropTable('{{%blog_likes}}');
        $this->dropTable('{{%blog_visitors}}');
        $this->dropTable('{{%blog_blog_category}}');
        $this->dropTable('{{%blog_blog_tag}}');
        $this->dropTable('{{%blogs}}');
        $this->dropTable('{{%blog_tags}}');
        $this->dropTable('{{%blog_categories}}');
    }
}
