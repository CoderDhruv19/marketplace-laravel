<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Listing;
class CategoryController extends Controller
{
 public function show(Category $category){$listings=Listing::with(['category','user'])->published()->where('category_id',$category->id)->latest()->paginate(12);return view('categories.show',compact('category','listings'));}
 public function city(string $city){$listings=Listing::with(['category','user'])->published()->where('city','like','%'.str_replace('-',' ',$city).'%')->latest()->paginate(12);$title='Listings in '.str_replace('-',' ',$city);return view('listings.index', ['listings'=>$listings,'categories'=>Category::orderBy('name')->get(),'pageTitle'=>$title]);}
 public function cityCategory(string $city,Category $category){$listings=Listing::with(['category','user'])->published()->where('city','like','%'.str_replace('-',' ',$city).'%')->where('category_id',$category->id)->latest()->paginate(12);$title=$category->name.' in '.str_replace('-',' ',$city);return view('listings.index',['listings'=>$listings,'categories'=>Category::orderBy('name')->get(),'pageTitle'=>$title]);}
}
