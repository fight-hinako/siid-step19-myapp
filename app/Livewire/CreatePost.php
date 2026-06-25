<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


#[Title("記事作成ページ")]
 class CreatePost extends Component
{
    #[Validate("required",message:"タイトルは3文字以上必須です。")]
    #[Validate("min:3",message:"タイトルは3文字以上で入力してください")]
    public $title="";
    #[Validate("required",message:"本文は必須です")]
    public $content="";

    public function save(){
        $this->validate();
    
       Post::create([
              'title'=>$this->title,
              'content'=>$this->content,
              'user_id'=>Auth::id(),
       ]);
        

        $this->reset(["title","content"]);
        session()->flash("status","記事を投稿しました");

        // return $this->redirect('posts/create',navigate:true);
    }

    public function render()
    {
        return view('livewire.create-post');
    }
}

?>