<?php
namespace App\Http\Controllers;
use App\Models\Listing;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class ListingController extends Controller
{
 public function index(Request $request){$query=Listing::with(['category','user'])->published();if($request->filled('q'))$query->where(fn($q)=>$q->where('name','like','%'.$request->q.'%')->orWhere('detail','like','%'.$request->q.'%'));if($request->filled('city'))$query->where('city','like','%'.$request->city.'%');if($request->filled('category'))$query->whereHas('category',fn($q)=>$q->where('slug',$request->category));if($request->filled('type'))$query->where('type',$request->type);if($request->get('sort')==='price_low')$query->orderBy('price');elseif($request->get('sort')==='price_high')$query->orderByDesc('price');else $query->latest();$listings=$query->paginate(12)->withQueryString();$categories=Category::orderBy('name')->get();return view('listings.index',compact('listings','categories'));}
 public function create(){return view('listings.form',['categories'=>Category::orderBy('name')->get(),'editing'=>false]);}
 public function store(Request $request){$data=$this->validated($request);$data['user_id']=$request->user()->id;$data['slug']=Str::slug($data['name']).'-'.Str::lower(Str::random(6));if($request->hasFile('image'))$data['image_path']=$request->file('image')->store('listings','public');unset($data['image']);$listing=Listing::create($data);return redirect()->route('listings.show',$listing)->with('success','Your listing is live!');}
 public function show(Listing $listing){abort_unless($listing->status==='published'||auth()->id()===$listing->user_id,404);$listing->load(['category','user']);$related=Listing::with('category')->published()->where('category_id',$listing->category_id)->where('id','!=',$listing->id)->latest()->take(4)->get();return view('listings.show',compact('listing','related'));}
 public function edit(Listing $listing){$this->authorizeOwner($listing);return view('listings.form',['listing'=>$listing,'categories'=>Category::orderBy('name')->get(),'editing'=>true]);}
 public function update(Request $request,Listing $listing){$this->authorizeOwner($listing);$data=$this->validated($request);if($data['name']!==$listing->name)$data['slug']=Str::slug($data['name']).'-'.Str::lower(Str::random(6));if($request->hasFile('image')){if($listing->image_path)Storage::disk('public')->delete($listing->image_path);$data['image_path']=$request->file('image')->store('listings','public');}unset($data['image']);$listing->update($data);return redirect()->route('listings.show',$listing)->with('success','Listing updated successfully.');}
 public function destroy(Listing $listing){$this->authorizeOwner($listing);if($listing->image_path)Storage::disk('public')->delete($listing->image_path);$listing->delete();return redirect()->route('dashboard')->with('success','Listing deleted.');}
 private function authorizeOwner(Listing $listing):void{abort_unless(auth()->id()===$listing->user_id,403);}
 private function validated(Request $request):array{return $request->validate(['type'=>'required|in:product,service','name'=>'required|string|max:120','detail'=>'required|string|min:20|max:5000','category_id'=>'required|exists:categories,id','subcategory'=>'nullable|string|max:100','country'=>'required|string|max:100','state'=>'required|string|max:100','city'=>'required|string|max:100','area'=>'nullable|string|max:120','price'=>'nullable|numeric|min:0|max:999999999','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096','status'=>'nullable|in:published,draft']);}
}
