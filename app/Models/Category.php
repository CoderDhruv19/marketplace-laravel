<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Category extends Model
{
    public function getRouteKeyName(): string { return 'slug'; }
    protected $fillable=['name','slug','icon'];
    public function listings(): HasMany { return $this->hasMany(Listing::class); }
}
