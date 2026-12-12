<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Listing extends Model
{
    public function getRouteKeyName(): string { return 'slug'; }
    protected $fillable=['user_id','category_id','type','name','slug','detail','subcategory','country','state','city','area','price','image_path','status'];
    protected function casts(): array { return ['price'=>'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function scopePublished($query) { return $query->where('status','published'); }
}
