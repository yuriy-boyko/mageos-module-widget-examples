<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Block\Widget;

/**
 * Filterable Grid: items linked to the values of up to two filters, filtered in the browser.
 */
class FilterGrid extends AbstractWidget
{
    /** the filters of the widget: parameter of the label => [parameter with the values, row field of an item] */
    private const FILTERS = [
        'filter1_label' => ['repeatable_filter1', 'filter1'],
        'filter2_label' => ['repeatable_filter2', 'filter2'],
    ];

    /**
     * The filters that have values
     *
     * @return list<array{key: string, label: string, values: list<array{id: string, title: string}>}>
     */
    public function getFilters(): array
    {
        $filters = [];
        foreach (self::FILTERS as $label => [$source, $field]) {
            $values = $this->getValues($field, $this->getRepeatableField($source));
            if ($values) {
                $filters[] = ['key' => $field, 'label' => $this->getText($label), 'values' => $values];
            }
        }

        return $filters;
    }

    /**
     * The values an item is linked to, of all filters
     *
     * @param array<string,mixed> $item
     * @return list<array{id: string, title: string}>
     */
    public function getItemValues(array $item): array
    {
        $values = [];
        foreach (self::FILTERS as [$source, $field]) {
            $values[] = $this->getValues($field, $this->getLinkedRows($source, $item[$field] ?? ''));
        }

        return array_merge(...$values);
    }

    /**
     * Id and title of the rows that have both
     *
     * The filter's key is part of the id, because row ids are unique in their table only.
     *
     * @param string $key
     * @param array<int,array<string,mixed>> $rows
     * @return list<array{id: string, title: string}>
     */
    private function getValues(string $key, array $rows): array
    {
        $values = [];
        foreach ($rows as $row) {
            $id = is_scalar($row['_id'] ?? null) ? (string)$row['_id'] : '';
            $title = is_scalar($row['title'] ?? null) ? trim((string)$row['title']) : '';
            if ($id !== '' && $title !== '') {
                $values[] = ['id' => $key . '-' . $id, 'title' => $title];
            }
        }

        return $values;
    }
}
