<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Story extends Model {
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $guarded = [];
    protected function casts(): array {
        return ['working'=>'array','approved'=>'array','published_at'=>'datetime'];
    }
    public function scopeVisible($query) {
        return $query->whereNotNull('approved')->where('published_at','<=',now());
    }
}
