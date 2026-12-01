<?php

namespace ErnestDefoe\Typesense\Search\Post;

use ErnestDefoe\Typesense\Search\AbstractTypesenseFulltextFilter;

class FulltextFilter extends AbstractTypesenseFulltextFilter
{
    protected function databaseFilter(): string
    {
        return \Flarum\Post\Filter\FulltextFilter::class;
    }

    protected function index(): string
    {
        return 'posts';
    }

    protected function queryBy(): string
    {
        return 'content';
    }

    protected function idColumn(): string
    {
        return 'posts.id';
    }
}
