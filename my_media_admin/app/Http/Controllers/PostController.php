<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index(){
        $category = Category::get();
        $post = Post::get();
        return view('admin.post.index',compact('category','post'));
    }

    //create post
    public function createPost(Request $request){
        $validator = $this->validation($request);

        if ($validator->fails()){
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        if(!empty($request->postImage)){
            $file = $request->file('postImage');
            $fileName = uniqid().'_'.$file->getClientOriginalName();
            $file->move(public_path().'/postImage',$fileName);
            $data = $this->getPostData($request,$fileName);
        }else{
            $data = $this->getPostData($request,NULL);
        }

        Post::create($data);

        return back();
    }

    //get data to create
    private function getPostData($request,$fileName){
        return [
            'title' => $request->postTitle,
            'description' => $request->postDescription,
            'category_id' => $request->postCategory,
            'image' => $fileName
        ];
    }

    //delete post
    public function deletePost($id){
        $postData = Post::where('post_id',$id)->first();
        $dbImageName = $postData->image;

        Post::where('post_id',$id)->delete();

        if(File::exists(public_path().'/postImage/'.$dbImageName)){
            File::delete(public_path().'/postImage/'.$dbImageName);
        }

        return back()->with(['deleteSuccess' => 'Post deleted successfully!']);
    }

    //direct to update page
    public function updatePage($id){
        $postDetails = Post::where('post_id',$id)->first();
        $category = Category::get();
        return view('admin.post.update',compact('postDetails','category'));
    }

    //update post
    public function updatePost($id,Request $request){
        $validator = $this->validation($request);

        if ($validator->fails()){
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $this->updateData($request);

        if(isset($request->postImage)){
            //get image name from client
            $file = $request->file('postImage');
            $fileName = uniqid().'_'.$file->getClientOriginalName();

            $data['image'] = $fileName;

            //get image name from database
            $postData = Post::where('post_id',$id)->first();
            $dbImageName = $postData->image;

            //delete image from public folder
            if(File::exists(public_path().'/postImage/'.$dbImageName)){
                File::delete(public_path().'/postImage/'.$dbImageName);
            }

            //store new image under public folder
            $file->move(public_path().'/postImage',$fileName);

            //update new data with new image
            Post::where('post_id',$id)->update($data);
        }else{
            Post::where('post_id',$id)->update($data);
        }

        return to_route('admin#post')->with(['updateSuccess'=>'Post updated successfully!']);
    }

    //get update data
    private function updateData($request){
        return [
            'title' => $request->postTitle,
            'description' => $request->postDescription,
            'category_id' => $request->postCategory
        ];
    }

    //validation check
    private function validation($request){
        return Validator::make($request->all(),[
            'postTitle' => 'required',
            'postDescription' => 'required',
            'postCategory' => 'required'
        ]);
    }
}
