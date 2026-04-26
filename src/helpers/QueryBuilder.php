<?php
/**
 * Database Query Helper
 * Extends Database class with proper LIMIT/OFFSET handling
 */

namespace App\Helpers;

class QueryBuilder {
    /**
     * Build pagination query with proper LIMIT/OFFSET handling
     */
    public static function buildPaginationQuery($baseQuery, $limit, $offset) {
        return $baseQuery . " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
    }
}
