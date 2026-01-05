<?php

namespace App\Models;

use CodeIgniter\Model;

class CriteriaModel extends Model
{
    protected $table            = 'tbl_criteria';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['criteria_code', 'name', 'category_id'];

    public function getCategorywithCriteria()
    {
        $this->select('tbl_criteria.*, tbl_category.name as category_name')
            ->join('tbl_category', 'tbl_criteria.category_id = tbl_category.id', 'left')
            ->orderBy('category_name', 'ASC')
            ->orderBy('criteria_code', 'ASC');
        return $this->findAll();
    }

    /**
     * Get criteria for a specific category ordered by criteria_code numerically.
     * This ensures values like 1,2,...9,10 are sorted in natural numeric order.
     *
     * @param int $category_id
     * @return array
     */
    public function getByCategoryOrdered(int $category_id)
    {
        // CAST to unsigned so string numbers sort numerically (works on MySQL).
        // If your DB doesn't support CAST(... AS UNSIGNED) you can change this to an appropriate cast or
        // use orderBy('criteria_code', 'ASC') as fallback.
        return $this->where('category_id', $category_id)
            ->orderBy('CAST(criteria_code AS UNSIGNED)', 'ASC')
            ->findAll();
    }
}
