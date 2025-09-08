<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'content', 'image'];

    public function categories()
    {
        return $this->belongsToMany(BlogCategory::class, 'blog_category_blog'); // table pivot exacte
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tag'); // table pivot exacte
    }
}


