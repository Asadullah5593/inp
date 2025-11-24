<?php

namespace App\Http\Controllers\Site;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Post\Entities\Post;
use Modules\User\Entities\User;
use Response;
use Sentinel;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Redirect;
use Cartalyst\Sentinel\Checkpoints\ThrottlingException;
use Cartalyst\Sentinel\Checkpoints\NotActivatedException;
use Modules\Post\Entities\Category;
use Modules\Post\Entities\SubCategory;
use App\PostCategory;
use Session;
use DB;

class DataImportController extends Controller
{

    protected function test()
    {
        set_time_limit(0);
        ini_set('memory_limit','-1');
        ini_set('max_execution_time',360);

       try{
        
        $log = array();

        $per_batch        = 1000;
        $total_count      = 11000;
        $num_batches      = ceil($total_count / $per_batch);
        $limit            = 0;

        for ($page=0; $page < $num_batches; $page++)
        {
            $skip        = $page * $per_batch ;

            $posts = DB::connection('mysql1')->table('wp_posts2')
            ->skip($skip)
            ->limit($per_batch)
            ->orderBy('id','desc')
            ->get();

            foreach($posts as $key => $post){
                
                $term_data = DB::connection('mysql1')->table('wp_term_relationships')
                    ->join('wp_term_taxonomy', 'wp_term_relationships.term_taxonomy_id', '=', 'wp_term_taxonomy.term_id')
                    ->join('wp_terms', 'wp_term_taxonomy.term_taxonomy_id', '=', 'wp_terms.term_id')
                    ->where('wp_term_relationships.object_id' , $post->ID)
                    ->get();

                echo "<pre>";
                // print_r($term_data);
                echo "<br>";
                echo "*****************************************************";
                echo "DATA DONE";

                $this->savePost($post,$term_data);

            $limit = $per_batch;
                
            }   
           
        }

        $log[] = '[Success] Completed '. $total_count .' records';
        echo "<pre>";
        print_r($log);
        echo "<br>";
       }
       catch (\Exception $e) {
            \Log::error($e->getMessage());
            return $e->getMessage();
        }
    }

    public function savePost($post_data,$term_data)
    {
        // $post_data = $post_data->select('ID','title');
        // dd($post_data);
        $old_id = Post::where('old_id',$post_data->ID)->first();

        return DB::transaction(function () use ($post_data,$term_data,$old_id)
        {
            if(!isset($old_id->id))
            {
                $post = new Post;

                $id =  Post::max('id')+1;

                $post->id               = $id;

                $post->old_id           = $post_data->ID;
                
                if(isset($post_data->post_title))
                {
                    $post->title        = $post_data->post_title;
                }

                if(isset($post_data->post_name))
                {
                    $post->slug         = $post_data->post_name;
                }

                if(isset($post_data->post_content))
                {
                    $post->content      = $post_data->post_content;
                }

                if(isset($post_data->post_author))
                {
                    $post->user_id      = 4;
                }

                if(isset($post_data->post_date))
                {
                    $post->created_at   = $post_data->post_date;
                }

                if(isset($post_data->post_modified))
                {
                    $post->updated_at   = $post_data->post_modified;
                }

                $post->language     = 'en';
                $post->duration     = '1969-12-31 19:00:00';
                $post->order        = 3;
                $post->post_type    = 'article';
                $post->visibility   = 1;
                $post->status       = 1;
                $post->save();

                if(isset($post->id) && @count($term_data > 0))
                {
                    foreach($term_data as $term) {
        
                        $post_category    = new PostCategory;

                        $category = Category::where('slug', 'like', '%' . $term->name. '%')->where('language', 'en')->first();

                        if(isset($post_category->id))
                        {
                            $post_category->post_id         =   $post->id;
                            $post_category->category_id     =   $category->id;
                            
                            if($post_category->subCategory)
                            {
                                $post_category->sub_category_id =   1;
                            }
                            else{
                                $post_category->sub_category_id =   NULL;
                            }
                        }
                        else{
                            if($term->name === "China Pakistan" )
                            {
                                $category_name = "Xinhua";
                                
                                $sub_category_id = 2;
                            }
                            else if($term->name = "INP-WealthPK")
                            {
                                $category_name = "Wealth";
                                $sub_category_id = NULL;
                            }
                            else if($term->name = "Sports")
                            {
                                $category_name = "Sports";
                                $sub_category_id = NULL;
                            }
                            else{
                                $category_name = "Pakistan";
                                $sub_category_id = NULL;
                            }

                            $category = Category::where('slug', 'like', '%' . $category_name. '%')->where('language', 'en')->first();
                            
                            $post_category->post_id         =   $post->id;
                            $post_category->category_id     =   $category->id;
                            $post_category->sub_category_id =   $sub_category_id;
                            
                            // if($post_category->subCategory)
                            // {
                            //     $post_category->sub_category_id =   1;
                            // }
                            // else{
                            //     $post_category->sub_category_id =   NULL;
                            // }
                            
                        }

                        $post_category->save();
                        
                    }
                }
            }
        });
    }
 
    protected function importCSV()
    {
        $file = public_path('csv/posts.csv');

        $posts = $this->csvToArray($file);

        return DB::transaction(function () use ($posts)
        {
            for ($i = 0; $i < count($posts); $i++)
            {
                if(isset($posts[$i][9]))
                {
                    $prev_id = PostCategory::where('post_id',$posts[$i][0])->first();
                    if(!isset($prev_id->id))
                    {
                        $post_category    = new PostCategory;

                        $post_category->post_id         = $posts[$i][0];
                        $post_category->category_id     = $posts[$i][9];
                        
                        if(isset($posts[$i][10]))
                        {
                            $post_category->sub_category_id = $posts[$i][10];
                        }
                        
                        $post_category->save();
                    }
                }
            }
        });
        return 'Job done'; 
    }


    protected function importUsersCSV()
    {
        $file = public_path('csv/prev_inp_posts2.csv');

        $posts = $this->csvToArray($file);
        // dd($posts);
        for ($i = 0; $i < count($posts); $i ++)
        {
            $post = new Post;

            $id =  Post::max('id')+1;

            $post->id           = $id;
            
            if(isset($posts[$i]['title']))
            {
                $post->title        = $posts[$i]['title'];
            }

            if(isset($posts[$i]['slug']))
            {
                $post->slug         = $posts[$i]['slug'];
            }

            if(isset($posts[$i]['content']))
            {
                $post->content      = $posts[$i]['content'];
            }

            if(isset($posts[$i]['user_id']))
            {
                $post->user_id      = $posts[$i]['user_id'];
            }

            if(isset($posts[$i]['created_at']))
            {
                $post->created_at   = $posts[$i]['created_at'];
            }

            if(isset($posts[$i]['updated_at']))
            {
                $post->updated_at   = $posts[$i]['updated_at'];

            }

            $post->language     = 'en';
            $post->duration     = '1969-12-31 19:00:00';
            $post->order        = 3;
            $post->post_type    = 'article';
            $post->visibility   = 1;
            $post->status       = 1;
            

           $post->save();
        }

        return 'Job done'; 
    }

    function csvToArray($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename))
            return false;

        $header = null;
        $data = array();

        if (($handle = fopen($filename, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {

                if (!$header)
                    $header = $row;
                else
                    // $header = $row;
                    // $data[] = array_combine($header, $row);
                    $data[] = $row;
                    // $data[] = $row;
            }
            fclose($handle);
        }

        return $data;
    }

    // protected function importUsersCSV()
    // {
    //     $file = public_path('csv/wp_users.csv');

    //     $users = $this->csvToArray($file);
        
    //     for ($i = 0; $i < count($users); $i ++)
    //     {
    //         return DB::transaction(function () use ($users,$i)
    //         {
    //             $id =  User::max('id')+1;
                

    //             $user = new User;
    //             $user->id           = $id;
                
    //             if(isset($users[$i][4]))
    //             {
    //                 $user->email        = $users[$i][4];
    //             }
    //             if(isset($users[$i][2]))
    //             {
    //                 $user->password     = $users[$i][2];
    //             }
    //             if(isset($users[$i][7]))
    //             {
    //                 $user->first_name   = $users[$i][7];
    //             }
    //             if(isset($users[$i][6]))
    //             {
    //                 $user->created_at   = $users[$i][6];
    //             }
    //             if(isset($users[$i][1]))
    //             {
    //                 $user->is_active    = 1;
    //             }
                
    //             $user->save();

    //             if(isset($user->id))
    //             {
    //                 $role = Sentinel::findRoleBySlug('user');

    //                 $role->users()->attach($user);

    //             }
    //         });
    //     }

    //     return 'User imported successfully'; 
    // }

}
