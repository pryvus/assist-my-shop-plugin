<?php

class ASSISTMYSHOP_Source
{
    use ASSISTMYSHOP_Trait_Logger;

    private array $_source_impls = [];

    public function __construct()
    {
        $this->register_source_impl('post', new ASSISTMYSHOP_Source_Post());
        $this->register_source_impl('product', new ASSISTMYSHOP_Source_Product());
        $this->register_source_impl('order', new ASSISTMYSHOP_Source_Order());
    }

    private function register_source_impl(string $type, ASSISTMYSHOP_Source_Interface $impl): void
    {
        $this->_source_impls[$type] = $impl;
    }

    private function get_source_impl(string $type): ?ASSISTMYSHOP_Source_Interface
    {
        return $this->_source_impls[$type] ?? null;
    }

    public function get_items(string $type): array
    {
        $source_impl = $this->get_source_impl($type);
        if (! $source_impl) {
            
            return [];
        }
        return $source_impl->get_items();
    }

    public function get_items_count(string $type): int
    {
        $source_impl = $this->get_source_impl($type);
        if (! $source_impl) {
            return 0;
        }
        return $source_impl->get_items_count();
    }

    public function get_item_ids(string $type): array
    {
        $source_impl = $this->get_source_impl($type);
        if (! $source_impl) {
            return [];
        }
        return $source_impl->get_item_ids();
    }

    public function get_item_by_id(string $type, int $id): array
    {
        $source_impl = $this->get_source_impl($type);
        if (! $source_impl) {
            return [];
        }
        return $source_impl->get_item_by_id($id);
    }

    public function get_items_by_ids(string $type, array $ids): array
    {
        $source_impl = $this->get_source_impl($type);
        if (! $source_impl) {
            return [];
        }

        return $source_impl->get_items_by_ids($ids);
    }

    public function get_items_page(string $type, int $page, int $per_page): array
    {
        $source_impl = $this->get_source_impl($type);
        if (! $source_impl) {
            return [];
        }
        return $source_impl->get_items_page($page, $per_page);
    }
}
