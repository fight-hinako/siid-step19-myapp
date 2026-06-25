<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;

class EditPost extends Component
{

        public Post $post;
        
        #[Validate('required |min:3')]
        public $title ='';
      
        #[Validate('required')]
        public $content ='';

        public function mount(Post $post){
            if($post->user_id !== Auth::id()){
                abort(403);
            }
            $this->post = $post;
            $this->title = $post->title;
            $this->content = $post->content;
        }

        public function update(){
            $this ->validate();

            if($this->post->user_id !== Auth::id()){
                abort(403);
            }
            $this->post->update([
                'title'=>$this->title,
                'content'=>$this->content,
            ]);

            session()->flash("status","記事を更新しました!");

            return $this->redirect('/my-posts',navigate:true);

        }
    public function render()
    {
        return view('livewire.edit-post');
    }
}