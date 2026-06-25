<div class="max-w-3xl mx-auto p-6">
    <div class="mb-6">
         <flux:button href="{{ route('posts') }}" wire:navigate icon="arrow-left" variant="primary">
                一覧に戻る
        </flux:button>
    </div>

    <div class="mb-8 border-b border-zinc-200 dark:border-zinc-700">
        <flux:heading size="lg" level="1" class="font-bold mb-4">{{ $post->title }}</flux:heading>
         <div class="flex items-center text-sm text-grey-500 gap-2 mb-2">
            <div class="flex items-center gap-1 mr-2">
              <flux:icon.user class="w-4 h-4"/>
              <span> {{ $post->user->name }}</span>
            </div>
            <div class="flex items-center gap-1">
              <flux:icon.calendar class="w-4 h-4"/>
              <span> {{ $post->created_at->format('Y/m/d') }}</span>
            </div>
         </div>
    </div>

   <div class="text-lg leading-relaxed text-grey-800 dark:text-grey-200 mt-5">
        {!! nl2br(e($post->content)) !!}
    </div>
</div>