<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class userController extends Controller
{
    public function index(Request $request){


        $users = User::query();

        $users->when($request->keyword,function($query,$keyword){
            
            $query->where(function($q) use ($keyword){
                
                $q->where('name','like','%'.$keyword.'%')
                    ->orWhere('email','like','%'.$keyword.'%');
            
                });
        
            });
        
            $users = $users->paginate(10);


        return view('users.index',[
            'users'=> $users
        ]);

    }

    public function create(){
        return view('users.create');
    }
    public function store(Request $request){
        
        $input = $request->validate([
            'name'=>'required|string|min:3|max:255|regex:/^[\pL\s]+$/u',
            'email'=> 'required|email|min:3|max:255|unique:users,email',
            'password'=>'required|min:6'
        ]);
        
        User::create($input);
        return redirect()
                ->route('user.index')
                ->with('status','Usuário Cadastrado com sucesso');
    }

    public function edit(User $user){
        $user->load(['profile','interreses']);
        $roles = Role::all();
        return view('users.edit',[
            'user'=>$user,
            'roles'=>$roles
        ]);

    }
    public function update(User $user, Request $request){

        $input = $request->validate([
            'name'=>'required|string|min:3|max:255|regex:/^[\pL\s]+$/u',
            'email'=> 'required|email|min:3|max:255|unique:users,email,'.$user->id,
           'password'=>'exclude_if:password,null|min:6|required'
        ]);

        $user->fill($input);
        $user->save();
        
        return redirect()
                ->route('user.edit',$user->id)
                ->with('status','Usuário editado com sucesso');
    }
    public function updateProfile(User $user, Request $request){
        
        $input = $request->validate([
            'type'=>'required',
            'address'=> 'nullable'
        ]);
        UserProfile::updateOrCreate([
            'user_id'=> $user->id
        ],[
            'type'=>$input['type'],
            'address'=>$input['address']
        ]);
        
        return back()
                ->with('status','Perfil do usuário editado com sucesso');
       
    }
    public function updateInterrese(User $user, Request $request){
        
        $input = $request->validate([
            'interreses' => 'nullable|array'
        ]);

        $user->interreses()->delete();

        if(!empty($input['interreses'])){
            $user->interreses()->createMany($input['interreses']);
        }
        

         return back()
                ->with('status','Interreses do usuário editado com sucesso');
    }
    public function updateRoles(User $user, Request $request){
       
        
        $input = $request->validate([
            'roles' => 'required|array'
        ]);

        $user->roles()->sync($input['roles']);

        return back()
                ->with('status','Cargos do usuário editado com sucesso');

    }

    public function destroy(User $user){
        

        $user->delete();

        return redirect()
                ->route('user.index')
                ->with('status','Usuário '.$user->name.' excluido com sucesso');
    }

}
