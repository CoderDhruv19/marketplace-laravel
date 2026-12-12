<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
 public function index(Request $request){$listings=$request->user()->listings()->with('category')->latest()->paginate(10);return view('listings.dashboard',compact('listings'));}
}
