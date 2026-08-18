<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class ProfileController extends Controller
{
    public function index(){
       $user_id= Auth::User()->id;
       $user= User::where('id', $user_id)->first();
       return view('admin/profile',['user'=>$user]);
    }

    public function updateProfile(Request $request){
       
        $id = Auth::user()->id;

        $validator = Validator::make($request->all(),[
            'name' => 'required|min:5|max:20',
            'email' => 'required|email|unique:users,email,'.$id.',id'
        ]);
      if($validator->passes()){
        $user=User::find($id);
        $user->name=$request->name;
        $user->email = $request->email;
        $user->bio = $request->bio;
        $user->designation = $request->designation;
        $user->save();
        session()->flash('success','Profile updated successfully.');
      }
 return redirect()
        ->back()
        ->withErrors($validator)
        ->withInput();
    }
    public function profilePicUpdate(Request $request){
        
        $id = Auth::user()->id;

        $validator = Validator::make($request->all(),[
            'image' => 'required|image'
        ]);

        if ($validator->passes()) {

            $image = $request->image;
            $ext = $image->getClientOriginalExtension();
            $imageName = $id.'-'.time().'.'.$ext;
            $image->move(public_path('/profile_pic/'), $imageName);


            // Create a small thumbnail
            $sourcePath = public_path('/profile_pic/'.$imageName);
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);
//return response()->json($request->all());
            // crop the best fitting 5:3 (600x360) ratio and resize to 600x360 pixel
            $image->cover(78, 78);
            $image->toPng()->save(public_path('/profile_pic/thumb/'.$imageName));
            // crop the best fitting 5:3 (600x360) ratio and resize to 600x360 pixel
            File::delete(public_path('/profile_pic/'.$imageName));
            $image->cover(300, 95);
            $image->toPng()->save(public_path('/profile_pic/'.$imageName));
            // Delete Old Profile Pic
            File::delete(public_path('/profile_pic/thumb/'.Auth::user()->image));
            File::delete(public_path('/profile_pic/'.Auth::user()->image));

            User::where('id',$id)->update(['image' => $imageName]);

            session()->flash('success','Profile picture updated successfully.');

            return response()->json([
                'status' => true,
                'errors' => []
            ]);

        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
}
