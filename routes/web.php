<?php

use App\Models\Student;
use App\Http\Controllers\AdminsController;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\PostsController;
use App\Models\Country;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use App\Models\Photo;
use App\Models\Tag;
use App\Models\Video;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Route;
use PhpParser\Node\Stmt\Foreach_;
use Illuminate\Support\Facades\DB;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/contect', function () {
//     return "تماس با ما";
// });

// Route::get('/about', function () {
//     return "درباره ما";
// });

// Route::get('/users/{id}', function ($id) {
//     return "آیدی کاربر برابر است با:" . $id;
// });

// Route::get('/admin/pages', function () {

// })->name('admin');

// Route::redirect('/about', '/admin/pages', 301);

// Route::prefix('user')->group(function(){
//     Route::get('posts/example', function () {
//         return "صفحه مدیریت";
//     });
//     Route::get('login', function () {
//         return "صفحه ورود";
//     });
// });

// Route::get('/show', function () {
//     $ahza= Student::all();
//     dd($ahza);
// });

// Route::get('/peyman', [AdminsController::class,'index']);

// Route::get('/posts/{id?}', [PostsController::class, 'index']);

// Route::get('/home/{id}/{name}/{password}', [PostsController::class, 'showMyView']);
// Route::get('/p', function () {
//     return view('Peges.index1');
// });
// Route::get('/payam', [PostsController::class, 'foreach']);
// Route::get('/insert',[PostsController::class,'insert']);
// Route::get('/select',[PostsController::class,'select']);
// Route::get('/update',[PostsController::class,'updated']);
// Route::get('/delete',[PostsController::class,'deleted']);
// Route::get('/posts', [PostsController::class, 'getAllPost']);
// Route::get('/save-post', [PostsController::class, 'savePost']);
// Route::get('/update-post', [PostsController::class, 'updatePost']);
// Route::get('/delete-post', [PostsController::class, 'deletePost']);
// Route::get('/data-trash', [PostsController::class, 'workWhithTrash']);
// Route::get('/restore-trash', [PostsController::class, 'restorePost']);
// Route::get('/force-delete-post', [PostsController::class, 'forceDelete']);
// Route::get('/form',[PostsController::class,'formInsert']);
// Route::post('/insert',[PostsController::class,'insertt']);
// Route::get('/login', function () {
//         return view('Peges/login');
//     });
// Route::get('/form-login',[PostsController::class,'login']);
// Route::post('/login1',[PostsController::class,'serach']);



// Eloquent Relationship

// One To One

// Route::get('user/{id}/post',function($id){
//     $user_post=User::find($id)->post;
//     return $user_post;
// });
// Route::get('post/{id}/user',function($id){
//     $post_user=Post::find($id)->user;
//     return $post_user;
// });


// One To Many

// Route::get('user/{id}/posts', function ($id) {
//     $user_posts = User::find($id)->posts;
//     foreach ($user_posts as $post) {
//         echo $post->name;
//         echo "</br>";
//     }
// });


// Many To Many

// Route::get('user/{id}/roles', function ($id) {
//     $user = User::find($id);
//     foreach ($user->roles as $role) {
//         echo $role->name;
//         echo "</br>";
//     }
// });
// Route::get('role/{id}/users', function ($id) {
//     $role = Role::find($id);
//     foreach ($role->users as $user) {
//         echo $user->name;
//         echo "</br>";
//     }
// });


// Has Many Through

// Route::get('user/country', function () {
//     $country = Country::find(2);
//     foreach ($country->posts as $post) {
//         echo $post->name;
//         echo "</br>";
//     }
// });


// Polymorphic

// Route::get('user/photos', function () {
//     $user = User::find(10);
//     foreach ($user->photos as $photo) {
//         echo $photo->path;
//         // echo "</br>";

//     }
// });

// Route::get('post/photos', function () {
//     $post = Post::find(3);
//     foreach ($post->photos as $photo) {
//         echo $photo->path;
//         // echo "</br>";
//     }
// });
// Route::get('photo/{id}/user',function($id){
//     $photo=Photo::find($id);
//     return $photo->imageable;
// });
// Route::get('post/tags', function(){
//     $post=Post::find(4);
//     foreach ($post->tags as $tag) {
//         echo $tag->name;
//         echo '</br>';
//     }
// });
// Route::get('video/tags', function(){
//     $video=Video::find(1);
//     foreach ($video->tags as $tag) {
//         echo $tag->name;
//         echo '</br>';
//     }
// });
// Route::get('tag/{id}/post',function($id){
//     $tag=Tag::find($id);
//     foreach ($tag->posts as $post) {
//         echo $post->pass;
//         echo '</br>';
//     }
// });


//CRUD One To Many
// Route::get('create', function () {
//     $user = User::find(1);
//     $post = new Post();
//     $post->name = 'payam';
//     $post->pass = 'borji123456';

//     $user->posts()->save($post);
// });

// Route::get('read', function () {
//     $user = User::find(1);
//     foreach ($user->posts as $post) {
//         echo $post->name;
//         echo "<br/>";
//     }
// });

// Route::get('update', function () {
//     $user=User::find(1);
//     $user->posts()->whereId(11)->update(['name'=>'Ahmad','pass'=>'987']);
// });

// Route::get('delete',function(){
//     $user=User::find(1);
//     $user->posts()->delete();
// });


//CRUD Many To Many
// Route::get('create',function(){
//     $user=User::find(24);
//     $role= new Role();
//     $role->name='نویسنده';
//     $user->roles()->save($role);
// });

// Route::get('read', function(){
//     $user=User::find(24);
//     foreach($user->roles as $role){
//         echo $role->name;
//         echo "<br/>";
//     }
// });

// Route::get('update',function(){
//     $user=User::find(24);
//     if ($user->has('roles')) {
//         foreach ($user->roles as $role) {
//             if ($role->name == 'نویسنده') {
//                 $role->name='خبرنگار';
//                 $role->save();
//             }
//         }
//     }
// });

// Route::get('delete',function(){
//     $user=User::find(24);
//     if ($user->has('roles')) {
//         foreach($user->roles as $role){
//             if($role->name== 'خبرنگار'){
//                 $role->delete();
//             }
//         }
//     }
// });


// // Attach and Detach and Sync in Relationship Many To Many

// Route::get('detach',function(){
//     $user=User::find(25);
//     $user->roles()->detach();
// });
// Route::get('attach',function(){
//     $user=User::find(25);
//     $user->roles()->attach([1,2]);
// });
// Route::get('sync',function(){
//     $user=User::find(25);
//     $user->roles()->sync([1]);
// });

// CRUD Polymorphic

// Route::get('create', function () {
//     $video = Video::find(1);
//     $video->tags()->Create(['name' => 'java']);
// });

// Route::get('read', function () {
//     $video = Video::find(1);
//     foreach ($video->tags as $tag) {
//         echo $tag->name;
//         echo "<br>";
//     }
// });

// Route::get('update', function () {
//     $video = Video::find(1);
//     $tag = $video->tags;
//     $newtags = $tag->where('id', 3)->first();
//     $newtags->name = 'pyton';
//     $newtags->save();
// });

// Route::get('delete', function () {
//     $video = Video::find(1);
//     $tag = $video->tags;
//     $deletetags= $tag->where('id',3)->first();
//     $deletetags->delete();
// });


                                                // CRUD in Form

Route::resource('/posts', FormsController::class);
