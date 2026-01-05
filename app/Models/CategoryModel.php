<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'tbl_category';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['category_code', 'name', 'parent', 'is_parent', 'is_divisi', 'ruas_id'];

    public function getCategoryHierarchy($ruasId = null, $isDivisi = false)
    {
        // Jika tidak ada ruasId (Semua Ruas)
        if (empty($ruasId)) {
            $category = $this->where('is_divisi !=', 1)->findAll();
        } else {
            if ($isDivisi) {
                $category = $this->where('is_divisi', 1)
                    ->where('ruas_id', (int)$ruasId)
                    ->findAll();
            } else {
                $category = $this->where('is_divisi', 0)->findAll();
            }
        }

        $categoriesById = [];
        foreach ($category as $cat) {
            $categoriesById[$cat['id']] = $cat;
            $categoriesById[$cat['id']]['children'] = [];
        }

        $hierarchy = [];

        foreach ($categoriesById as $id => &$cat) {
            if ($cat['is_parent'] == 1 && $cat['parent'] == 0) {
                // parent utama
                $hierarchy[$id] = &$cat;
            } elseif ($cat['parent'] != 0) {
                // child, masukkan ke parentnya
                $categoriesById[$cat['parent']]['children'][] = &$cat;
            } else {
                // single category (tidak punya parent & bukan parent)
                $hierarchy[$id] = &$cat;
            }
        }

        $sortFunc = function ($a, $b) {
            return version_compare($a['category_code'], $b['category_code']);
        };

        // Urutkan parent
        usort($hierarchy, $sortFunc);

        // Urutkan children di setiap parent
        foreach ($hierarchy as &$parent) {
            if (!empty($parent['children'])) {
                usort($parent['children'], $sortFunc);
            }
        }
        unset($parent); // good practice

        return $hierarchy;
    }


    // public function getCategoryHierarchy()
    // {
    //     $category = $this->where('is_divisi', 0)->findAll();

    //     $categoriesById = [];
    //     foreach ($category as $cat) {
    //         $categoriesById[$cat['id']] = $cat;
    //         $categoriesById[$cat['id']]['children'] = [];
    //     }

    //     $hierarchy = [];

    //     foreach ($categoriesById as $id => &$cat) {
    //         if ($cat['is_parent'] == 1 && $cat['parent'] == 0) {
    //             // parent utama
    //             $hierarchy[$id] = &$cat;
    //         } elseif ($cat['parent'] != 0) {
    //             // child, masukkan ke parentnya
    //             $categoriesById[$cat['parent']]['children'][] = &$cat;
    //         } else {
    //             // single category (tidak punya parent & bukan parent)
    //             $hierarchy[$id] = &$cat;
    //         }
    //     }

    //     $sortFunc = function ($a, $b) {
    //         return version_compare($a['category_code'], $b['category_code']);
    //     };

    //     // Urutkan parent
    //     usort($hierarchy, $sortFunc);

    //     // Urutkan children di setiap parent
    //     foreach ($hierarchy as &$parent) {
    //         if (!empty($parent['children'])) {
    //             usort($parent['children'], $sortFunc);
    //         }
    //     }
    //     unset($parent); // good practice

    //     return $hierarchy;
    // }
}
