<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'name',
        'badge_color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function getByCategory(string $category, array $default = [])
    {
        $options = static::where('category', $category)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->pluck('name')
            ->toArray();

        $result = !empty($options) ? $options : $default;

        // Ensure 'Lainnya' option is always placed at the very bottom
        if (in_array('Lainnya', $result)) {
            $result = array_values(array_diff($result, ['Lainnya']));
            $result[] = 'Lainnya';
        }

        return $result;
    }
}
