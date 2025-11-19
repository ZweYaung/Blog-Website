<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    //direct to category list
    public function index(){
        $category = Category::get();
        return view('admin.category.index',compact('category'));
    }


    //search category
    public function searchCategory(Request $request){
        $category = Category::where('title','LIKE','%'.$request->categorySearchKey.'%')->get();
        return view('admin.category.index',compact('category'));
    }

    //category create
    public function createCategory(Request $request){
        $validator = $this->validation($request);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        Category::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return back()->with(['createSuccess' => 'Category created successfully!']);
    }

    //delete category
    public function deleteCategory($id){
        Category::where('category_id',$id)->delete();

        return back()->with(['deleteSuccess'=>'Category deleted successfully!']);
    }

    //update category page
    public function updatePage($id){
        $category = Category::where('category_id',$id)->first();
        // dd($category->toArray());
        return view('admin.category.editCategory',compact('category'));
    }

    //update category
    public function updateCategory(Request $request,$id){
        $validator = $this->validation($request,$id);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        Category::where('category_id',$id)->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect()->route('admin#category');
    }

    //category validation
    private function validation($request){
        $validation = Validator::make($request->all(),
        [
            'title' => 'required',
            'description' => 'required'
        ]);

        return $validation;
    }
}
