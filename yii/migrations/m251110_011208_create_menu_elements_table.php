<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%menu_elements}}`.
 */
class m251110_011208_create_menu_elements_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->menuElements();
        $this->menuElementsBrand();
        $this->menuElementsBrandItems();
        $this->menuElementsCategory();
        $this->menuElementsGroup();
        $this->menuElementsLink();
        $this->menuElementsFilter();
        $this->menuElementsPropertyList();
        $this->menuElementsPropertyListItems();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%menu_elements_property_list_items}}');
        $this->dropTable('{{%menu_elements_property_list}}');
        $this->dropTable('{{%menu_elements_catalog_filter}}');
        $this->dropTable('{{%menu_elements_link}}');
        $this->dropTable('{{%menu_elements_group}}');
        $this->dropTable('{{%menu_elements_category}}');
        $this->dropTable('{{%menu_elements_brand_items}}');
        $this->dropTable('{{%menu_elements_brand}}');
        $this->dropTable('{{%menu_elements}}');
    }

    private function menuElements()
    {
        $this->createTable('{{%menu_elements}}', [
            'id' => $this->primaryKey(),
            'type' => $this->string()->notNull()->comment('Тип элемента меню'),
            'active' => $this->boolean()->notNull()->defaultValue(false)->comment('Активность'),
            'sort' => $this->integer()->notNull()->defaultValue(500)->comment('Сортировка'),
            'parent_menu_element_id' => $this->integer()->null()->comment('Родительский элемент'),
            'icon' => $this->integer()->null()->comment('Иконка'),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements-parent_menu_element_id',
            'menu_elements',
            'parent_menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements-icon',
            'menu_elements',
            'icon',
            'files',
            'id',
            'SET NULL'
        );
    }

    private function menuElementsCategory()
    {
        $this->createTable('{{%menu_elements_category}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'category_id' => $this->integer()->notNull()->comment('Категория'),
            'all_name' => $this->string()->null()->comment('Общее название'),
            'all_link' => $this->string()->null()->comment('Ссылка'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements_category-menu_element_id',
            'menu_elements_category',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_category-category_id',
            'menu_elements_category',
            'category_id',
            'categories',
            'id',
            'CASCADE'
        );
    }

    private function menuElementsPropertyList()
    {
        $this->createTable('{{%menu_elements_property_list}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'category_id' => $this->integer()->notNull()->comment('Категория'),
            'property_list_id' => $this->integer()->notNull()->comment('Свойство типа список'),
            'use_all_items' => $this->boolean()->defaultValue(true)->comment('Использовать все элементы списка'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements_property_list-menu_element_id',
            'menu_elements_property_list',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_property_list-property_list_id',
            'menu_elements_property_list',
            'property_list_id',
            'properties',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_property_list-category_id',
            'menu_elements_property_list',
            'category_id',
            'categories',
            'id',
            'CASCADE'
        );
    }

    private function menuElementsPropertyListItems()
    {
        $this->createTable('{{%menu_elements_property_list_items}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'category_id' => $this->integer()->notNull()->comment('Категория'),
            'property_list_id' => $this->integer()->notNull()->comment('Свойство типа список'),
            'property_list_item_id' => $this->integer()->notNull()->comment('Конкретный элемент'),
            'image' => $this->integer()->null()->comment('Картинка'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements_property_list_items-category_id',
            'menu_elements_property_list_items',
            'category_id',
            'categories',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_property_list_items-menu_element_id',
            'menu_elements_property_list_items',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_property_list_items-property_list_id',
            'menu_elements_property_list_items',
            'property_list_id',
            'properties',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_property_list_items-property_list_item_id',
            'menu_elements_property_list_items',
            'property_list_item_id',
            'property_list_items',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_property_list_items-image',
            'menu_elements_property_list_items',
            'image',
            'files',
            'id',
            'SET NULL'
        );
    }

    private function menuElementsBrand()
    {
        $this->createTable('{{%menu_elements_brand}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'category_id' => $this->integer()->null()->comment('Категория'),
            'use_all_brands' => $this->boolean()->defaultValue(true)->comment('Использовать все элементы списка'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements_brand-menu_element_id',
            'menu_elements_brand',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_brand-category_id',
            'menu_elements_brand',
            'category_id',
            'categories',
            'id',
            'CASCADE'
        );
    }

    private function menuElementsBrandItems()
    {
        $this->createTable('{{%menu_elements_brand_items}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'category_id' => $this->integer()->null()->comment('Категория'),
            'brand_id' => $this->integer()->null()->comment('Бренд'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements_brand_items-menu_element_id',
            'menu_elements_brand_items',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_brand_items-category_id',
            'menu_elements_brand_items',
            'category_id',
            'categories',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_brand_items-brand_id',
            'menu_elements_brand_items',
            'brand_id',
            'brands',
            'id',
            'CASCADE'
        );
    }

    private function menuElementsGroup()
    {
        $this->createTable('{{%menu_elements_group}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'name' => $this->string()->notNull()->comment('Название'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements_group-menu_element_id',
            'menu_elements_group',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );
    }

    private function menuElementsLink()
    {
        $this->createTable('{{%menu_elements_link}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'name' => $this->string()->notNull()->comment('Название'),
            'url' => $this->string()->notNull()->comment('Url'),
        ]);

        $this->addForeignKey(
            'fk-menu_elements_link-menu_element_id',
            'menu_elements_link',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );
    }

    private function menuElementsFilter()
    {
        $this->createTable('{{%menu_elements_catalog_filter}}', [
            'id' => $this->primaryKey(),
            'menu_element_id' => $this->integer()->notNull()->comment('Родительский элемент'),
            'catalog_filter_id' => $this->integer()->notNull()->comment('Фильтр'),
            'name' => $this->string()->null()->comment('Общее название'),
            'image' => $this->integer()->null()->comment('Картинка'),
        ]);

        $this->addForeignKey(
            'fk-mecf-menu_element_id',
            'menu_elements_catalog_filter',
            'menu_element_id',
            'menu_elements',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-mecf-catalog_filter_id',
            'menu_elements_catalog_filter',
            'catalog_filter_id',
            'catalog_filters',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-menu_elements_catalog_filter-image',
            'menu_elements_catalog_filter',
            'image',
            'files',
            'id',
            'SET NULL'
        );
    }
}