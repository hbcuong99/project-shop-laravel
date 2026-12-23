<?php

namespace App\Http\Services\Post;

use App\Models\Post;
use Illuminate\Support\Facades\Session;

class PostService
{
    /**
     * Top-level posts an item can be placed under.
     */
    public function getParent(?int $exceptId = null)
    {
        return Post::where('parent_id', 0)
            ->when($exceptId, fn ($query) => $query->whereKeyNot($exceptId))
            ->get();
    }

    /**
     * Every post: the list is drawn as a tree, so it cannot be split into pages.
     */
    public function getAll()
    {
        return Post::orderbyDesc('id')->get();
    }

    /**
     * @param  array<string, mixed>  $data  Validated post fields
     */
    public function create(array $data): void
    {
        Post::create($data);
        Session::flash('success', 'Post created');
    }

    /**
     * Delete a post together with its direct children.
     */
    public function destroy($request): bool
    {
        $post = Post::find((int) $request->input('id'));

        if ($post === null) {
            return false;
        }

        return Post::whereKey($post->id)->orWhere('parent_id', $post->id)->delete() > 0;
    }

    /**
     * @param  array<string, mixed>  $data  Validated post fields
     */
    public function update(array $data, Post $post): void
    {
        $post->update($data);
        Session::flash('success', 'Post update successful');
    }
}
